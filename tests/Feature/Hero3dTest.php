<?php

it('tidak merender lapisan 3D saat scene kosong', function () {
    config(['aksara.hero.scene' => null]);

    $this->get(route('beranda'))
        ->assertOk()
        ->assertDontSee('data-hero-scene', false)
        ->assertSee('Tampilkan informasi berikutnya dari Aksa');
});

it('merender scene dari config di atas Aksa 2D', function () {
    config(['aksara.hero.scene' => 'https://prod.spline.design/contoh/scene.splinecode']);

    $this->get(route('beranda'))
        ->assertOk()
        ->assertSee('data-hero-scene="https://prod.spline.design/contoh/scene.splinecode"', false)
        ->assertSee('Tampilkan informasi berikutnya dari Aksa');
});
