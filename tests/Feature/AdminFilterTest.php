<?php

use App\Models\Acceso;

test('admin panel filters in place without reloading the page', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);

    $this
        ->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('id="formFiltrosDocentes"', false)
        ->assertSee('id="filtroEstado"', false)
        ->assertSee('id="listaDocentes"', false)
        ->assertSee('data-lista-url=', false)
        ->assertSee('id="btnLimpiarBusqueda"', false)
        ->assertSee('id="btnEliminarFiltros"', false)
        ->assertSee('AbortController', false)
        ->assertSee("filtroEstado.addEventListener('change'", false)
        ->assertSee('history.replaceState', false)
        ->assertSee('fetch(url', false)
        ->assertDontSee('onchange="this.form.submit()"', false)
        ->assertDontSee('>Filtrar<', false);
});

test('admin panel applies the status filter from the query string', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);
    Acceso::factory()->create(['rol' => 'D', 'activo' => true, 'name' => 'Docente Activo']);
    Acceso::factory()->create(['rol' => 'D', 'activo' => false, 'name' => 'Docente Inactivo']);

    $this
        ->actingAs($admin)
        ->get('/admin?estado=desactivados')
        ->assertOk()
        ->assertSee('Docente Inactivo')
        ->assertDontSee('Docente Activo')
        ->assertSee('1 registro')
        ->assertSee('title="Eliminar filtros" aria-label="Eliminar filtros">Eliminar filtros</a>', false);
});

test('the live list route returns only the teachers fragment', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);
    Acceso::factory()->create(['rol' => 'D', 'name' => 'Docente Filtrado']);

    $this
        ->actingAs($admin)
        ->get('/admin/docentes/lista?search=Filtrado')
        ->assertOk()
        ->assertSee('Docente Filtrado')
        ->assertSee('id="cardDocentes"', false)
        ->assertDontSee('<html', false)
        ->assertDontSee('Panel de Administración');
});

test('the live list route is restricted to admins', function () {
    $docente = Acceso::factory()->create(['rol' => 'D']);

    $this
        ->actingAs($docente)
        ->get('/admin/docentes/lista')
        ->assertRedirect(route('dashboard'));
});

test('the records badge uses the info palette of the theme', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);

    $this
        ->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('<span class="badge bg-info">', false);

    $css = file_get_contents(resource_path('css/custom.css'));

    expect($css)
        ->toContain('.badge.bg-info')
        ->toContain('background-color: var(--info-bg)')
        ->toContain('#listaDocentes.is-loading');
});

test('the clear filters button uses a distinct warm tone', function () {
    $css = file_get_contents(resource_path('css/custom.css'));

    expect($css)
        ->toContain('.btn-clear-filters')
        ->toContain('--bs-btn-bg: var(--warn-bg)')
        ->toContain('--bs-btn-border-color: var(--warn-line)');
});

test('search clear button is visible when the search has text', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);

    $this
        ->actingAs($admin)
        ->get('/admin?search=Ana')
        ->assertOk()
        ->assertSee('class="btn btn-outline-secondary" id="btnLimpiarBusqueda"', false);
});
