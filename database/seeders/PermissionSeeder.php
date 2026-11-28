<?php

use Illuminate\Auth\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::create(['name' => 'admin_fai']);
        $dosen = Role::create(['name' => 'dosen_pembimbing']);
        $mahasiswa = Role::create(['name' => 'mahasiswa']);

        Permission::create(['name' => 'view_dashboard']);
        Permission::create(['name' => 'view_status_layanan']);
        Permission::create(['name' => 'submit_izin_penelitian']);

        $admin->givePermissionTo(Permission::all());
        $dosen->givePermissionTo(['view_dashboard', 'view_status_layanan']);
        $mahasiswa->givePermissionTo(['view_dashboard', 'submit_izin_penelitian']);
    }
}