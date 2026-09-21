<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ServiceOrder;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_balance_is_derived_from_movements_and_quantity_cannot_be_edited_directly(): void
    {
        $tenant = Tenant::create(['name' => 'Estoque', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $item = $this->actingAs($admin)->postJson('/api/stock-items', ['name' => 'Cabo', 'quantity' => 10])->assertCreated()->json('data');
        $this->assertSame('10.00', (string) StockItem::find($item['id'])->quantity);
        $this->assertSame('ENTRY', StockMovement::where('stock_item_id', $item['id'])->value('type'));
        $this->actingAs($admin)->postJson('/api/stock-movements', ['stock_item_id' => $item['id'], 'type' => 'EXIT', 'quantity' => 3])->assertCreated();
        $this->assertSame('7.00', (string) StockItem::find($item['id'])->quantity);
        $this->actingAs($admin)->putJson('/api/stock-items/'.$item['id'], ['name' => 'Cabo', 'quantity' => 99])->assertStatus(422);
    }

    public function test_os_material_consumption_is_atomic_and_not_duplicated(): void
    {
        $tenant = Tenant::create(['name' => 'OS estoque', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $client = Client::create(['tenant_id' => $tenant->id, 'name' => 'Cliente', 'status' => 'active']);
        $item = StockItem::create(['tenant_id' => $tenant->id, 'name' => 'Filtro', 'quantity' => 0, 'status' => 'active']);
        StockMovement::create(['tenant_id' => $tenant->id, 'stock_item_id' => $item->id, 'type' => 'ENTRY', 'quantity' => 5, 'reason' => 'Inicial', 'created_by' => $admin->id]);
        app(\App\Services\StockBalanceService::class)->synchronize($item);
        $order = ServiceOrder::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'number' => 'OS-EST-1', 'title' => 'Manutenção', 'status' => 'open', 'created_by' => $admin->id]);

        $this->actingAs($admin)->postJson('/api/service-orders/'.$order->id.'/items', ['stock_item_id' => $item->id, 'quantity' => 2])->assertCreated();
        $this->actingAs($admin)->postJson('/api/service-orders/'.$order->id.'/items', ['stock_item_id' => $item->id, 'quantity' => 2])->assertStatus(422);
        $this->assertSame('3.00', (string) StockItem::find($item->id)->quantity);
        $this->assertSame(1, StockMovement::where('type', 'OS_CONSUMPTION')->count());
    }

    public function test_stock_movement_is_reversed_with_a_new_state_instead_of_deleted(): void
    {
        $tenant = Tenant::create(['name' => 'Estorno estoque', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $item = StockItem::create(['tenant_id' => $tenant->id, 'name' => 'Peça', 'quantity' => 0, 'status' => 'active']);
        $movement = StockMovement::create(['tenant_id' => $tenant->id, 'stock_item_id' => $item->id, 'type' => 'ENTRY', 'quantity' => 4, 'created_by' => $admin->id]);
        app(\App\Services\StockBalanceService::class)->synchronize($item);
        $this->actingAs($admin)->postJson('/api/stock-movements/'.$movement->id.'/reverse', ['reason' => 'Lançamento incorreto'])->assertOk();
        $this->assertNotNull($movement->fresh()->reversed_at);
        $this->assertSame('0.00', (string) $item->fresh()->quantity);
    }
}
