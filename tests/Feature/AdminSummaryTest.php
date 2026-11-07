<?php

use App\Models\Acceso;

test('the summary counters use a compact row', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);
    Acceso::factory()->create(['rol' => 'D', 'activo' => true]);
    Acceso::factory()->create(['rol' => 'D', 'activo' => false]);

    $this
        ->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('row row-cols-1 row-cols-md-3 g-2 mb-3', false)
        ->assertSee('card-body d-flex align-items-center py-2 px-3', false)
        ->assertSee('fa-chalkboard-teacher fa-lg text-primary', false)
        ->assertSee('fa-user-check fa-lg text-success', false)
        ->assertSee('fa-user-slash fa-lg text-danger', false)
        ->assertSee('d-flex align-items-baseline gap-2', false)
        ->assertDontSee('fw-bold d-block lh-1', false)
        ->assertDontSee('fa-2x text-primary', false);
});
