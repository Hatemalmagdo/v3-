<?php

namespace Database\Seeders;

use App\Enums\ConsultantStatus;
use App\Enums\UserStatus;
use App\Models\Consultant;
use App\Models\User;
use App\Models\WorkScheduleTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with one HR, one Consultant.
     */
    public function run(): void
    {
        // 0. Ensure Roles Exist
        $hrRole = Role::firstOrCreate(['name' => 'hr', 'guard_name' => 'web']);
        $consultantRole = Role::firstOrCreate(['name' => 'consultant', 'guard_name' => 'web']);

        // 1. Active HR Admin
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'مدير الموارد البشرية',
                'email' => 'admin@fcpms.test',
                'password' => Hash::make('password'),
                'status' => UserStatus::ACTIVE,
            ]
        );
        $admin->syncRoles([$hrRole]);

        // 2. Active Field Consultant
        $consultantUser = User::firstOrCreate(
            ['username' => 'consultant'],
            [
                'name' => 'أحمد السالم (استشاري ميداني)',
                'email' => 'ahmed@fcpms.test',
                'password' => Hash::make('password'),
                'status' => UserStatus::ACTIVE,
            ]
        );
        $consultantUser->syncRoles([$consultantRole]);

        // 3. Seed Default Work Schedule Template
        $defaultTemplate = WorkScheduleTemplate::firstOrCreate(
            ['is_default' => true],
            [
                'name' => 'دوام كامل - 5 أيام عمل (افتراضي)',
                'description' => 'نظام الدوام الرسمي القياسي',
                'is_default' => true,
            ]
        );

        if ($defaultTemplate->wasRecentlyCreated || $defaultTemplate->days()->count() === 0) {
            $defaultTemplate->days()->createMany([
                ['day_of_week' => 0, 'is_working_day' => true],
                ['day_of_week' => 1, 'is_working_day' => true],
                ['day_of_week' => 2, 'is_working_day' => true],
                ['day_of_week' => 3, 'is_working_day' => true],
                ['day_of_week' => 4, 'is_working_day' => true],
                ['day_of_week' => 5, 'is_working_day' => false],
                ['day_of_week' => 6, 'is_working_day' => false],
            ]);
        }

        // 4. Seed Consultant profile
        Consultant::firstOrCreate(
            ['employee_number' => 'EMP-1001'],
            [
                'user_id' => $consultantUser->id,
                'full_name' => 'أحمد السالم',
                'phone' => '091-234-5678',
                'specialization' => 'هندسة مدنية وشبكات',
                'hire_date' => '2026-01-01',
                'work_schedule_template_id' => $defaultTemplate->id,
                'employment_status' => ConsultantStatus::ACTIVE,
                'notes' => 'استشاري',
            ]
        );
    }
}
