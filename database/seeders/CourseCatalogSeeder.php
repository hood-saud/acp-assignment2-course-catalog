<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Fictional teaching assignments for this demonstration, not university records.
        DB::transaction(function () {
            $instructors = [
                ['name' => 'Dr. Ahmed Alharbi', 'email' => 'ahmed@example.com', 'initials' => 'AA',
                    'specialty' => 'Web Development & Software Architecture',
                    'bio' => 'Ahmed focuses on building understandable web applications, from the first route to a well-structured database. His sample courses connect core concepts with small practical projects.'],
                ['name' => 'Dr. Sara Alshammari', 'email' => 'sara@example.com', 'initials' => 'SA',
                    'specialty' => 'Software Quality & Human-Centered Design',
                    'bio' => 'Sara explores how thoughtful design and systematic testing make software easier to use and maintain. Her sample courses emphasize clear reasoning and reliable engineering practices.'],
                ['name' => 'Dr. Khalid Alotaibi', 'email' => 'khalid@example.com', 'initials' => 'KA',
                    'specialty' => 'Artificial Intelligence & Data Systems',
                    'bio' => 'Khalid connects algorithms, data, and intelligent systems through approachable examples. His sample courses help students understand both how a method works and when to use it.'],
            ];
            $teachers = [];
            foreach ($instructors as $instructor) {
                $teachers[] = Instructor::updateOrCreate(['email' => $instructor['email']], $instructor);
            }

            $courses = [
                ['code' => 'SENG 231', 'title' => 'Object-Oriented Programming', 'category' => 'Programming', 'credits' => 3, 'level' => 'Foundation', 'teacher' => 0,
                    'summary' => 'Build reusable programs with classes, objects, and clear responsibilities.',
                    'description' => 'Explore the object-oriented approach to software development. Practice encapsulation, inheritance, composition, and polymorphism by designing small programs whose parts are easy to understand and reuse.',
                    'learning_outcomes' => ['Design classes with focused responsibilities.', 'Apply inheritance and composition appropriately.', 'Use interfaces and polymorphism to simplify code.']],
                ['code' => 'SENG 232', 'title' => 'Data Structures & Algorithms', 'category' => 'Computer Science', 'credits' => 3, 'level' => 'Foundation', 'teacher' => 2,
                    'summary' => 'Choose the right structures and algorithms to solve problems efficiently.',
                    'description' => 'Study arrays, linked lists, stacks, queues, trees, and graphs. Compare searching and sorting strategies, and reason about running time and memory use when selecting a solution.',
                    'learning_outcomes' => ['Implement common data structures.', 'Compare time and space complexity.', 'Choose structures for practical problems.']],
                ['code' => 'SENG 242', 'title' => 'User Experience Design', 'category' => 'Design', 'credits' => 3, 'level' => 'Foundation', 'teacher' => 1,
                    'summary' => 'Turn an understanding of people into useful, approachable interfaces.',
                    'description' => 'Learn how user research informs interaction design. Move from user needs and task analysis to information architecture, wireframes, and usability evaluation with attention to accessibility.',
                    'learning_outcomes' => ['Identify user needs through research.', 'Create wireframes for common tasks.', 'Evaluate usability and accessibility.']],
                ['code' => 'SENG 351', 'title' => 'Database Management Systems', 'category' => 'Data', 'credits' => 3, 'level' => 'Intermediate', 'teacher' => 2,
                    'summary' => 'Model connected information and query it with confidence using SQL.',
                    'description' => 'Develop relational data models, normalize tables, and write SQL queries. Explore constraints, joins, indexes, and transactions as tools for keeping stored information consistent and useful.',
                    'learning_outcomes' => ['Design relational schemas with keys and constraints.', 'Write queries using joins and aggregation.', 'Explain normalization and transactions.']],
                ['code' => 'SENG 353', 'title' => 'Software Project Management', 'category' => 'Management', 'credits' => 2, 'level' => 'Intermediate', 'teacher' => 1,
                    'summary' => 'Plan software work, manage risks, and help a team deliver together.',
                    'description' => 'Examine software project planning from defining scope to tracking progress. Practice effort estimation, scheduling, risk assessment, and communication while considering the responsibilities of a project team.',
                    'learning_outcomes' => ['Create a work breakdown structure and schedule.', 'Assess project risks and responses.', 'Monitor progress against a plan.']],
                ['code' => 'SENG 362', 'title' => 'Web Engineering', 'category' => 'Web Development', 'credits' => 3, 'level' => 'Intermediate', 'teacher' => 0,
                    'summary' => 'Connect the browser, server, and database in a well-designed application.',
                    'description' => 'Investigate the architecture of web applications and the HTTP request-response cycle. Develop maintainable server-side features and consider validation, security, and the separation of presentation from application logic.',
                    'learning_outcomes' => ['Explain HTTP requests and responses.', 'Organize a web application into layers.', 'Apply validation and basic security practices.']],
                ['code' => 'SENG 363', 'title' => 'Software Modeling & Simulation', 'category' => 'Systems', 'credits' => 3, 'level' => 'Intermediate', 'teacher' => 2,
                    'summary' => 'Use models and simulation experiments to understand system behavior.',
                    'description' => 'Represent real processes using conceptual and executable models. Explore events, resources, queues, and random inputs, then design experiments and interpret results while recognizing the limits of a model.',
                    'learning_outcomes' => ['Define a model and its assumptions.', 'Build a simple discrete-event simulation.', 'Interpret simulation results.']],
                ['code' => 'SENG 364', 'title' => 'Software Testing & Quality Assurance', 'category' => 'Quality', 'credits' => 3, 'level' => 'Intermediate', 'teacher' => 1,
                    'summary' => 'Design meaningful tests and build confidence in software behavior.',
                    'description' => 'Study testing at the unit, integration, and system levels. Derive test cases from requirements and code, record defects clearly, and learn how automation supports repeatable quality checks.',
                    'learning_outcomes' => ['Design boundary and equivalence tests.', 'Distinguish unit, integration, and system testing.', 'Document defects with reproducible steps.']],
                ['code' => 'SENG 494', 'title' => 'Advanced Computer Programming', 'category' => 'Web Development', 'credits' => 3, 'level' => 'Advanced', 'teacher' => 0,
                    'summary' => 'Bring PHP, Laravel, Blade, and Eloquent together in a working project.',
                    'description' => 'Build database-backed web applications with Laravel. Follow requests through routes and controllers, render reusable Blade templates, and use Eloquent models and migrations to work with related data.',
                    'learning_outcomes' => ['Create routes and controllers with Artisan.', 'Build reusable Blade layouts and components.', 'Implement Eloquent relationships and seeders.']],
                ['code' => 'SENG 498', 'title' => 'Fundamentals of Artificial Intelligence', 'category' => 'Artificial Intelligence', 'credits' => 3, 'level' => 'Advanced', 'teacher' => 2,
                    'summary' => 'Explore how intelligent agents search, reason, and solve problems.',
                    'description' => 'Introduce intelligent agents, state-space search, heuristics, and constraint satisfaction. Compare approaches using small examples and consider how problem representation affects solution quality.',
                    'learning_outcomes' => ['Formulate state-space search problems.', 'Compare uninformed and heuristic search.', 'Model constraint satisfaction problems.']],
            ];
            foreach ($courses as $course) {
                $course['instructor_id'] = $teachers[$course['teacher']]->id;
                unset($course['teacher']);
                Course::updateOrCreate(['code' => $course['code']], $course);
            }
        });
    }
}
