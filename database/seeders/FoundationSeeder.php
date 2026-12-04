<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Level;
use App\Models\Permission;
use App\Models\Product;
use App\Models\ProductPackage;
use App\Models\Programme;
use App\Models\Role;
use App\Models\RoleGroup;
use App\Models\Specialty;
use Illuminate\Database\Seeder;

class FoundationSeeder extends Seeder
{
    public function run(): void
    {
        $groupNames = [
            'platform' => 'Platform operations',
            'institutions' => 'Institution administration',
            'learning' => 'Learning and assessment',
            'content' => 'Academic content',
            'partnerships' => 'Partnership programme',
        ];

        $groups = [];

        foreach ($groupNames as $key => $name) {
            $groups[$key] = RoleGroup::updateOrCreate(['key' => $key], ['name' => $name]);
        }

        $permissionNames = [
            'institutions.view' => 'View institutions',
            'institutions.review' => 'Review institution applications',
            'institutions.manage' => 'Manage institution settings',
            'institutions.members.invite' => 'Invite institution members',
            'institutions.members.manage' => 'Manage institution members',
            'institutions.licences.manage' => 'Manage institution licences',
            'academics.manage' => 'Manage academic programmes',
            'courses.manage' => 'Manage courses',
            'courses.learn' => 'Access enrolled courses',
            'courses.teach' => 'Teach assigned courses',
            'content.manage' => 'Manage learning content',
            'content.review' => 'Review learning content',
            'content.publish' => 'Publish learning content',
            'products.manage' => 'Manage exam preparation products',
            'partnerships.manage' => 'Manage partnership programmes',
            'partnerships.enrol' => 'Manage partnership enrolments',
            'commerce.manage' => 'Manage products and orders',
            'payments.refund' => 'Process payment refunds',
            'tutors.manage' => 'Manage tutor assignments',
            'announcements.manage' => 'Manage announcements',
            'audit.view' => 'View audit records',
        ];

        $permissions = [];

        foreach ($permissionNames as $key => $name) {
            $permissions[$key] = Permission::updateOrCreate(
                ['key' => $key],
                ['name' => $name],
            );
        }

        $allPermissionKeys = array_keys($permissionNames);
        $roles = [
            'super_admin' => [
                'name' => 'Super administrator',
                'scope' => 'platform',
                'group' => 'platform',
                'permissions' => $allPermissionKeys,
            ],
            'content_manager' => [
                'name' => 'Content manager',
                'scope' => 'platform',
                'group' => 'content',
                'permissions' => [
                    'academics.manage', 'courses.manage', 'content.manage',
                    'content.review', 'content.publish', 'products.manage',
                ],
            ],
            'partnership_manager' => [
                'name' => 'Partnership manager',
                'scope' => 'platform',
                'group' => 'partnerships',
                'permissions' => [
                    'partnerships.manage', 'partnerships.enrol', 'tutors.manage',
                ],
            ],
            'tutor' => [
                'name' => 'Tutor',
                'scope' => 'platform',
                'group' => 'learning',
                'permissions' => ['courses.teach'],
            ],
            'student' => [
                'name' => 'Student',
                'scope' => 'platform',
                'group' => 'learning',
                'permissions' => ['courses.learn'],
            ],
            'institution_admin' => [
                'name' => 'Institution administrator',
                'scope' => 'institution',
                'group' => 'institutions',
                'permissions' => [
                    'institutions.view', 'institutions.manage', 'institutions.members.invite',
                    'institutions.members.manage', 'institutions.licences.manage',
                    'academics.manage', 'courses.manage', 'courses.teach',
                    'courses.learn', 'content.manage', 'content.review', 'content.publish',
                    'announcements.manage', 'audit.view',
                ],
            ],
            'institution_manager' => [
                'name' => 'Institution manager',
                'scope' => 'institution',
                'group' => 'institutions',
                'permissions' => [
                    'institutions.view', 'institutions.members.invite',
                    'institutions.members.manage', 'academics.manage', 'courses.manage',
                    'courses.teach', 'courses.learn', 'content.manage', 'announcements.manage',
                ],
            ],
            'institution_tutor' => [
                'name' => 'Institution tutor',
                'scope' => 'institution',
                'group' => 'learning',
                'permissions' => ['courses.teach', 'courses.learn'],
            ],
            'institution_student' => [
                'name' => 'Institution student',
                'scope' => 'institution',
                'group' => 'learning',
                'permissions' => ['courses.learn'],
            ],
        ];

        foreach ($roles as $key => $definition) {
            $role = Role::updateOrCreate(
                ['key' => $key],
                [
                    'role_group_id' => $groups[$definition['group']]->id,
                    'name' => $definition['name'],
                    'scope' => $definition['scope'],
                ],
            );

            $role->permissions()->sync(
                collect($definition['permissions'])
                    ->map(fn (string $permissionKey): int => $permissions[$permissionKey]->id)
                    ->all(),
            );
        }

        foreach ([1 => 'HND Level 100', 2 => 'HND Level 200'] as $code => $name) {
            Level::updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'sort_order' => $code],
            );
        }

        $computing = Department::updateOrCreate(
            ['code' => 'COMPUTING'],
            ['name' => 'Computing', 'is_active' => true],
        );
        $business = Department::updateOrCreate(
            ['code' => 'BUSINESS'],
            ['name' => 'Business', 'is_active' => true],
        );

        $computingProgramme = Programme::updateOrCreate(
            ['code' => 'HND-COMPUTING'],
            [
                'department_id' => $computing->id,
                'slug' => 'hnd-computing',
                'name' => 'Higher National Diploma in Computing',
                'qualification' => 'HND',
                'is_active' => true,
            ],
        );
        $businessProgramme = Programme::updateOrCreate(
            ['code' => 'HND-BUSINESS'],
            [
                'department_id' => $business->id,
                'slug' => 'hnd-business',
                'name' => 'Higher National Diploma in Business',
                'qualification' => 'HND',
                'is_active' => true,
            ],
        );

        foreach ([
            [
                'programme' => $computingProgramme,
                'code' => 'SOFTWARE-ENGINEERING',
                'slug' => 'software-engineering',
                'name' => 'Software Engineering',
            ],
            [
                'programme' => $computingProgramme,
                'code' => 'COMPUTER-NETWORKS',
                'slug' => 'computer-networks',
                'name' => 'Computer Networks',
            ],
            [
                'programme' => $businessProgramme,
                'code' => 'ACCOUNTING-FINANCE',
                'slug' => 'accounting-finance',
                'name' => 'Accounting & Finance',
            ],
            [
                'programme' => $businessProgramme,
                'code' => 'MARKETING',
                'slug' => 'marketing',
                'name' => 'Marketing',
            ],
            [
                'programme' => $businessProgramme,
                'code' => 'BUSINESS-MANAGEMENT',
                'slug' => 'business-management',
                'name' => 'Business Management',
            ],
            [
                'programme' => $businessProgramme,
                'code' => 'HUMAN-RESOURCE-MANAGEMENT',
                'slug' => 'human-resource-management',
                'name' => 'Human Resource Management',
            ],
        ] as $specialty) {
            Specialty::updateOrCreate(
                ['code' => $specialty['code']],
                [
                    'programme_id' => $specialty['programme']->id,
                    'slug' => $specialty['slug'],
                    'name' => $specialty['name'],
                    'is_active' => true,
                ],
            );
        }

        foreach ([
            'hnd_exam_prep' => [
                'name' => 'HND Exam Preparation',
                'package_key' => 'hnd_exam_prep_standard',
                'package_name' => 'Exam Preparation Access',
            ],
            'institutional_lms' => [
                'name' => 'Institutional LMS',
                'package_key' => 'institutional_lms_standard',
                'package_name' => 'Institution LMS Access',
            ],
            'hnd_partnership' => [
                'name' => 'HND Partnership Programme',
                'package_key' => 'hnd_partnership_standard',
                'package_name' => 'Partnership Programme Access',
            ],
        ] as $key => $definition) {
            $product = Product::updateOrCreate(
                ['key' => $key],
                ['name' => $definition['name'], 'status' => 'active'],
            );

            ProductPackage::updateOrCreate(
                ['key' => $definition['package_key']],
                [
                    'product_id' => $product->id,
                    'name' => $definition['package_name'],
                    'status' => 'draft',
                ],
            );
        }
    }
}
