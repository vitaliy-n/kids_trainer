<?php

namespace Database\Seeders;

use App\Models\DevelopmentPlan;
use App\Models\Exercise;
use App\Models\PlanDay;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DevelopmentPlanTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'title' => 'Підготовка до школи',
                'description' => 'Комплексний план для дітей 5-6 років: когнітивний розвиток, мовлення та моторика',
                'categories' => ['cognitive', 'speech', 'motor'],
                'age_group' => '5-6y',
                'weeks' => 8,
            ],
            [
                'title' => 'Моторика для малюків',
                'description' => 'Розвиток крупної та дрібної моторики для дітей 1-2 років',
                'categories' => ['motor', 'coordination'],
                'age_group' => '1-2y',
                'weeks' => 4,
            ],
            [
                'title' => 'Сенсорний розвиток',
                'description' => 'Стимуляція сенсорних систем та тактильності для немовлят',
                'categories' => ['sensory', 'massage'],
                'age_group' => '6-12m',
                'weeks' => 6,
            ],
            [
                'title' => 'Нейрогімнастика комплекс',
                'description' => 'Комплекс нейрогімнастичних вправ для дітей 3-5 років',
                'categories' => ['neuro', 'coordination'],
                'age_group' => '3-4y',
                'weeks' => 4,
            ],
            [
                'title' => 'Соціально-емоційний розвиток',
                'description' => 'Розвиток соціальних навичок та емоційного інтелекту',
                'categories' => ['social', 'speech'],
                'age_group' => '2-3y',
                'weeks' => 6,
            ],
            [
                'title' => 'Універсальний план розвитку',
                'description' => 'Збалансований план з вправами з усіх категорій для гармонійного розвитку',
                'categories' => ['motor', 'coordination', 'neuro', 'sensory', 'speech', 'cognitive', 'social', 'massage'],
                'age_group' => null,
                'weeks' => 8,
            ],
        ];

        foreach ($templates as $tmpl) {
            $plan = DevelopmentPlan::create([
                'title' => $tmpl['title'],
                'description' => $tmpl['description'],
                'categories' => $tmpl['categories'],
                'age_group' => $tmpl['age_group'],
                'weeks' => $tmpl['weeks'],
                'status' => 'draft',
                'is_template' => true,
            ]);

            $this->generateTemplateDays($plan, $tmpl['categories'], $tmpl['age_group']);
        }
    }

    private function generateTemplateDays(DevelopmentPlan $plan, array $categories, ?string $ageGroup): void
    {
        $query = Exercise::where('is_active', true);
        if ($ageGroup) {
            $query->where('age_group', $ageGroup);
        }
        $query->whereIn('category', $categories);
        $exercises = $query->inRandomOrder()->get();

        if ($exercises->isEmpty()) {
            $exercises = Exercise::where('is_active', true)->inRandomOrder()->get();
        }

        $exPerDay = 4;
        $dayOffset = 0;

        for ($week = 1; $week <= $plan->weeks; $week++) {
            for ($day = 1; $day <= 7; $day++) {
                $planDay = PlanDay::create([
                    'development_plan_id' => $plan->id,
                    'week_number' => $week,
                    'day_number' => $day,
                ]);

                $start = ($dayOffset * $exPerDay) % $exercises->count();
                $dayExercises = $exercises->slice($start, $exPerDay);
                if ($dayExercises->count() < $exPerDay) {
                    $dayExercises = $exercises->random(min($exPerDay, $exercises->count()));
                }

                foreach ($dayExercises as $i => $ex) {
                    $planDay->exercises()->attach($ex->id, ['order' => $i + 1]);
                }

                $dayOffset++;
            }
        }
    }
}
