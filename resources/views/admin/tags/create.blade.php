@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <h1 class="text-3xl font-bold mb-2">➕ Lisa uus silt</h1>
            <p class="text-base-content/60 mb-6">Loo uus silt postituste märgistamiseks</p>
            
            <form method="POST" action="/admin/tags">
                @csrf
                
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-semibold">Sildi nimi</span>
                    </label>
                    <input type="text" name="name" class="input input-bordered" placeholder="Näiteks: Laravel" required>
                    <p class="text-sm text-base-content/50 mt-1">Näiteks: Laravel, PHP, DaisyUI, Blogi</p>
                </div>
                
                <div class="flex gap-4">
                    <button type="submit" class="btn btn-primary">💾 Salvesta</button>
                    <a href="/admin/tags" class="btn btn-ghost">Tagasi</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection