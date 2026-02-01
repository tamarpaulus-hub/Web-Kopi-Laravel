@extends('layout.app')

@push('konten')

<!-- @include('components.hero_section') -->
<x-hero_section />
<x-about_section />
<x-menu_section />
<x-product_section />
<x-contact_section />

@endpush