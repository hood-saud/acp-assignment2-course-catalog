<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_the_catalog(): void
    {
        $this->get('/')->assertRedirect('/courses');
    }

    public function test_catalog_lists_every_seeded_course_and_its_instructor(): void
    {
        $this->seed();
        $response = $this->get('/courses')->assertOk()->assertViewIs('courses.index');
        $this->assertDatabaseCount('courses', 10);
        $this->assertDatabaseCount('instructors', 3);
        foreach (Course::with('instructor')->get() as $course) {
            $response->assertSeeText($course->title)
                ->assertSeeText($course->instructor->name)
                ->assertSee(route('courses.show', ['id' => $course->id]));
        }
    }

    public function test_each_course_detail_displays_its_own_data_and_instructor(): void
    {
        $this->seed();
        foreach (Course::with('instructor')->get() as $course) {
            $response = $this->get('/courses/'.$course->id)
                ->assertOk()->assertViewIs('courses.show')
                ->assertViewHas('course', fn (Course $shown) => $shown->id === $course->id)
                ->assertSeeText($course->title)->assertSeeText($course->description)
                ->assertSeeText($course->instructor->name);
            foreach ($course->learning_outcomes as $outcome) {
                $response->assertSeeText($outcome);
            }
        }
    }

    public function test_missing_and_non_numeric_course_ids_return_404(): void
    {
        foreach (['999999', 'abc', '-1', '0', '1.5'] as $id) {
            $this->get('/courses/'.$id)->assertNotFound()->assertSeeText('A little off course.');
        }
    }

    public function test_an_empty_catalog_has_a_helpful_message(): void
    {
        $this->get('/courses')->assertOk()->assertSeeText('No courses available yet');
    }

    public function test_courses_without_outcomes_have_a_fallback_message(): void
    {
        $this->seed();
        $course = Course::firstOrFail();
        $course->update(['learning_outcomes' => []]);
        $this->get('/courses/'.$course->id)->assertOk()
            ->assertSeeText('Learning outcomes will be announced soon.');
    }

    public function test_reseeding_does_not_duplicate_the_catalog(): void
    {
        $this->seed();
        $originalIds = Course::orderBy('code')->pluck('id')->all();
        $this->seed();
        $this->assertDatabaseCount('instructors', 3);
        $this->assertDatabaseCount('courses', 10);
        $this->assertSame($originalIds, Course::orderBy('code')->pluck('id')->all());
    }

    public function test_eloquent_relationships_work_in_both_directions(): void
    {
        $this->seed();
        $this->assertSame([3, 3, 4], Instructor::withCount('courses')->orderBy('id')->pluck('courses_count')->all());
        foreach (Instructor::with('courses.instructor')->get() as $instructor) {
            foreach ($instructor->courses as $course) {
                $this->assertTrue($course->instructor->is($instructor));
            }
        }
    }

    public function test_foreign_key_rejects_a_course_with_an_unknown_instructor(): void
    {
        $this->seed();
        $course = Course::firstOrFail();
        $this->expectException(QueryException::class);
        $course->update(['instructor_id' => 999999]);
    }

    public function test_blade_escapes_database_content(): void
    {
        $this->seed();
        $course = Course::firstOrFail();
        $course->update(['title' => '<script>alert("example")</script>']);
        foreach (['/courses', '/courses/'.$course->id] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('&lt;script&gt;', false)
                ->assertDontSee('<script>alert', false);
        }
    }
}
