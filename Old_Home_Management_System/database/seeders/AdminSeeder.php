<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = DB::table('roles')
            ->where('RoleName', 'Admin')
            ->first();

        if (!$adminRole) {
            $roleID = DB::table('roles')->insertGetId([
                'RoleName' => 'Admin',
                'AccessLevel' => 7
            ]);
        } else {
            $roleID = $adminRole->RoleID;
        }

        $admins = [
            [
                'FirstName' => 'Collin',
                'LastName' => 'Williams',
                'Email' => 'collin@gmail.com',
                'Phone' => '7777777777',
                'Password' => 'collinPassword',
                'DOB' => '2000-01-01'
            ],
            [
                'FirstName' => 'Angel',
                'LastName' => 'Reyes',
                'Email' => 'angel@gmail.com',
                'Phone' => '88888888888',
                'Password' => 'angelPassword',
                'DOB' => '2000-02-02'
            ],
            [
                'FirstName' => 'Davion',
                'LastName' => 'Wagstaff',
                'Email' => 'davion@gmail.com',
                'Phone' => '9999999999',
                'Password' => 'davionPassword',
                'DOB' => '2000-03-03'
            ]
        ];

        foreach ($admins as $admin) {
            $existingUser = DB::table('users')
                ->where('Email', $admin['Email'])
                ->first();

            if (!$existingUser) {
                DB::table('users')->insert([
                    'FirstName' => $admin['FirstName'],
                    'LastName' => $admin['LastName'],
                    'Email' => $admin['Email'],
                    'Phone' => $admin['Phone'],
                    'Password' => Hash::make($admin['Password']),
                    'DOB' => $admin['DOB'],
                    'IsApproved' => true,
                    'RoleID' => $roleID
                ]);
            }
        }
    }
}
