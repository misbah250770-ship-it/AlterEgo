<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Flashcard;
use App\Models\FlashcardDeck;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $teacher1 = User::where('email', 'guru1@alterego.test')->firstOrFail();
        $teacher2 = User::where('email', 'guru2@alterego.test')->firstOrFail();

        $categoriesData = [
            [
                'slug' => 'pemrograman-dasar',
                'name_id' => 'Pemrograman Dasar',
                'name_en' => 'Programming Fundamentals',
                'description_id' => 'Logika pemrograman, variabel, struktur kontrol, dan algoritma problem solving.',
                'description_en' => 'Programming logic, variables, control flow, and algorithmic problem solving.',
                'icon' => 'terminal',
                'color_accent' => '#E10600',
                'sort_order' => 1,
            ],
            [
                'slug' => 'web-development',
                'name_id' => 'Web Development',
                'name_en' => 'Web Development',
                'description_id' => 'Bangun antarmuka modern dengan HTML5, CSS3, JavaScript, dan arsitektur responsif.',
                'description_en' => 'Build modern interfaces with HTML5, CSS3, JavaScript, and responsive architecture.',
                'icon' => 'globe',
                'color_accent' => '#FF3B30',
                'sort_order' => 2,
            ],
            [
                'slug' => 'database',
                'name_id' => 'Database & SQL',
                'name_en' => 'Database & SQL',
                'description_id' => 'Normalisasi, relasi antar tabel, indexing, serta optimasi query MySQL.',
                'description_en' => 'Normalization, table relationships, indexing, and MySQL query optimization.',
                'icon' => 'database',
                'color_accent' => '#B80000',
                'sort_order' => 3,
            ],
            [
                'slug' => 'jaringan',
                'name_id' => 'Jaringan Komputer',
                'name_en' => 'Computer Networks',
                'description_id' => 'Model OSI, TCP/IP, subnetting, DNS, HTTP/HTTPS, dan troubleshooting jaringan.',
                'description_en' => 'OSI model, TCP/IP, subnetting, DNS, HTTP/HTTPS, and network troubleshooting.',
                'icon' => 'network',
                'color_accent' => '#E10600',
                'sort_order' => 4,
            ],
            [
                'slug' => 'keamanan-siber',
                'name_id' => 'Keamanan Siber',
                'name_en' => 'Cybersecurity',
                'description_id' => 'OWASP Top 10, enkripsi, autentikasi aman, mitigasi XSS/SQLi, dan etika pertahanan.',
                'description_en' => 'OWASP Top 10, encryption, secure authentication, XSS/SQLi mitigation, and cyber defense.',
                'icon' => 'shield',
                'color_accent' => '#FF1744',
                'sort_order' => 5,
            ],
            [
                'slug' => 'ai-data',
                'name_id' => 'AI & Data Science',
                'name_en' => 'AI & Data Science',
                'description_id' => 'Dasar kecerdasan buatan, neural network, pemrosesan data, dan rekayasa prompt.',
                'description_en' => 'AI fundamentals, neural networks, data processing, and prompt engineering.',
                'icon' => 'cpu',
                'color_accent' => '#E10600',
                'sort_order' => 6,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
            $categories[$item['slug']] = Category::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $courses = $this->courseDefinitions($categories, $teacher1, $teacher2);

        foreach ($courses as $courseDef) {
            $course = Course::updateOrCreate(
                ['slug' => $courseDef['slug']],
                [
                    'category_id' => $courseDef['category_id'],
                    'teacher_id' => $courseDef['teacher_id'],
                    'title_id' => $courseDef['title_id'],
                    'title_en' => $courseDef['title_en'],
                    'subtitle_id' => $courseDef['subtitle_id'],
                    'subtitle_en' => $courseDef['subtitle_en'],
                    'description_id' => $courseDef['description_id'],
                    'description_en' => $courseDef['description_en'],
                    'level' => $courseDef['level'],
                    'language' => 'bilingual',
                    'thumbnail' => $courseDef['thumbnail'],
                    'status' => 'published',
                    'is_featured' => $courseDef['is_featured'],
                    'estimated_hours' => $courseDef['estimated_hours'],
                    'rating_avg' => $courseDef['rating_avg'],
                    'students_count' => $courseDef['students_count'],
                ]
            );

            $modules = [];
            foreach ($courseDef['modules'] as $mIndex => $modDef) {
                $module = Module::updateOrCreate(
                    ['course_id' => $course->id, 'sort_order' => $mIndex + 1],
                    [
                        'title_id' => $modDef['title_id'],
                        'title_en' => $modDef['title_en'],
                        'description_id' => $modDef['description_id'],
                        'description_en' => $modDef['description_en'],
                    ]
                );
                $modules[] = $module;

                foreach ($modDef['lessons'] as $lIndex => $lessonDef) {
                    Lesson::updateOrCreate(
                        ['module_id' => $module->id, 'slug' => $lessonDef['slug']],
                        [
                            'title_id' => $lessonDef['title_id'],
                            'title_en' => $lessonDef['title_en'],
                            'content_id' => $lessonDef['content_id'],
                            'content_en' => $lessonDef['content_en'],
                            'has_playground' => $lessonDef['has_playground'] ?? false,
                            'playground_html' => $lessonDef['playground_html'] ?? null,
                            'playground_css' => $lessonDef['playground_css'] ?? null,
                            'playground_js' => $lessonDef['playground_js'] ?? null,
                            'xp_reward' => $lessonDef['xp_reward'] ?? 30,
                            'duration_minutes' => $lessonDef['duration_minutes'] ?? 12,
                            'sort_order' => $lIndex + 1,
                        ]
                    );
                }
            }

            // Create Standard Quiz (10 questions) and Alter Ego Challenge Quiz (10 questions)
            $this->seedQuiz(
                $course,
                $modules[0],
                false,
                $courseDef['quizzes']['standard']
            );
            $this->seedQuiz(
                $course,
                $modules[1] ?? $modules[0],
                true,
                $courseDef['quizzes']['alter_ego']
            );

            // Create Flashcard Deck (20 cards)
            $deck = FlashcardDeck::updateOrCreate(
                ['course_id' => $course->id],
                [
                    'title_id' => $courseDef['deck']['title_id'],
                    'title_en' => $courseDef['deck']['title_en'],
                    'description_id' => $courseDef['deck']['description_id'],
                    'description_en' => $courseDef['deck']['description_en'],
                ]
            );

            foreach ($courseDef['deck']['cards'] as $cIndex => $card) {
                Flashcard::updateOrCreate(
                    ['flashcard_deck_id' => $deck->id, 'sort_order' => $cIndex + 1],
                    [
                        'front_id' => $card['front_id'],
                        'front_en' => $card['front_en'],
                        'back_id' => $card['back_id'],
                        'back_en' => $card['back_en'],
                        'code_snippet' => $card['code'] ?? null,
                    ]
                );
            }
        }
    }

    private function seedQuiz(Course $course, Module $module, bool $isAlterEgo, array $quizDef): void
    {
        $quiz = Quiz::updateOrCreate(
            ['course_id' => $course->id, 'is_alter_ego' => $isAlterEgo],
            [
                'module_id' => $module->id,
                'title_id' => $quizDef['title_id'],
                'title_en' => $quizDef['title_en'],
                'description_id' => $quizDef['description_id'],
                'description_en' => $quizDef['description_en'],
                'time_limit_minutes' => $isAlterEgo ? 12 : 15,
                'passing_score' => $isAlterEgo ? 80 : 70,
                'xp_reward' => $isAlterEgo ? 160 : 80,
                'randomize_questions' => true,
                'is_published' => true,
            ]
        );

        foreach ($quizDef['questions'] as $qIndex => $qDef) {
            $question = Question::updateOrCreate(
                ['quiz_id' => $quiz->id, 'sort_order' => $qIndex + 1],
                [
                    'type' => $qDef['type'],
                    'prompt_id' => $qDef['prompt_id'],
                    'prompt_en' => $qDef['prompt_en'],
                    'explanation_id' => $qDef['explanation_id'],
                    'explanation_en' => $qDef['explanation_en'],
                    'correct_text' => $qDef['correct_text'] ?? null,
                    'points' => $isAlterEgo ? 20 : 10,
                ]
            );

            if (! empty($qDef['options'])) {
                foreach ($qDef['options'] as $oIndex => $opt) {
                    QuestionOption::updateOrCreate(
                        ['question_id' => $question->id, 'sort_order' => $oIndex + 1],
                        [
                            'label_id' => $opt['id'],
                            'label_en' => $opt['en'],
                            'is_correct' => $opt['correct'],
                        ]
                    );
                }
            }
        }
    }

    private function courseDefinitions(array $categories, User $teacher1, User $teacher2): array
    {
        return [
            $this->programmingCourse($categories['pemrograman-dasar']->id, $teacher1->id),
            $this->webCourse($categories['web-development']->id, $teacher1->id),
            $this->databaseCourse($categories['database']->id, $teacher1->id),
            $this->networkCourse($categories['jaringan']->id, $teacher2->id),
            $this->securityCourse($categories['keamanan-siber']->id, $teacher2->id),
            $this->aiCourse($categories['ai-data']->id, $teacher2->id),
        ];
    }

    private function qMcq(string $pId, string $pEn, array $options, string $eId, string $eEn): array
    {
        return [
            'type' => 'mcq',
            'prompt_id' => $pId,
            'prompt_en' => $pEn,
            'options' => $options,
            'explanation_id' => $eId,
            'explanation_en' => $eEn,
        ];
    }

    private function qTf(string $pId, string $pEn, bool $isTrue, string $eId, string $eEn): array
    {
        return [
            'type' => 'true_false',
            'prompt_id' => $pId,
            'prompt_en' => $pEn,
            'options' => [
                ['id' => 'Benar', 'en' => 'True', 'correct' => $isTrue],
                ['id' => 'Salah', 'en' => 'False', 'correct' => ! $isTrue],
            ],
            'explanation_id' => $eId,
            'explanation_en' => $eEn,
        ];
    }

    private function qShort(string $pId, string $pEn, string $answer, string $eId, string $eEn): array
    {
        return [
            'type' => 'short_answer',
            'prompt_id' => $pId,
            'prompt_en' => $pEn,
            'correct_text' => $answer,
            'options' => [],
            'explanation_id' => $eId,
            'explanation_en' => $eEn,
        ];
    }

    private function programmingCourse(int $catId, int $teacherId): array
    {
        return [
            'category_id' => $catId,
            'teacher_id' => $teacherId,
            'slug' => 'algoritma-python-modern',
            'title_id' => 'Algoritma & Logika Pemrograman Modern',
            'title_en' => 'Modern Algorithms & Programming Logic',
            'subtitle_id' => 'Kuasai cara berpikir komputasional dari variabel hingga kompleksitas Big-O.',
            'subtitle_en' => 'Master computational thinking from variables to Big-O complexity.',
            'description_id' => 'Kursus ini membimbing pemula membangun mental model pemrograman yang kuat: tipe data, percabangan, perulangan, fungsi rekursif, dan struktur data dasar.',
            'description_en' => 'This course guides beginners to build a solid programming mental model: data types, conditionals, loops, recursion, and fundamental data structures.',
            'level' => 'beginner',
            'thumbnail' => 'terminal',
            'is_featured' => true,
            'estimated_hours' => 6,
            'rating_avg' => 4.92,
            'students_count' => 84,
            'modules' => [
                [
                    'title_id' => 'Fondasi Logika & Kontrol Alur',
                    'title_en' => 'Logic Foundations & Control Flow',
                    'description_id' => 'Memahami memori variabel, operator logika, dan alur eksekusi.',
                    'description_en' => 'Understanding variable memory, logical operators, and execution flow.',
                    'lessons' => [
                        [
                            'slug' => 'variabel-dan-tipe-data',
                            'title_id' => 'Variabel, Memori, dan Tipe Data',
                            'title_en' => 'Variables, Memory, and Data Types',
                            'content_id' => "## Mengapa Tipe Data Penting?\n\nDi balik setiap program ada cara komputer menyimpan nilai di memori. Variabel adalah label yang menunjuk ke lokasi memori tersebut.\n\n```python\nuser_name = \"Alya\"      # String\nxp_points = 1250        # Integer\naccuracy = 98.5         # Float\nis_alter_ego = True     # Boolean\n```\n\n### Poin Kunci\n- **Immutability**: beberapa tipe seperti `string` dan `tuple` di Python tidak berubah langsung di tempat.\n- **Dynamic vs Static Typing**: Python memeriksa tipe saat runtime, sedangkan TypeScript/Java memeriksa saat kompilasi.",
                            'content_en' => "## Why Do Data Types Matter?\n\nBehind every program lies how the computer stores values in memory. A variable is a label pointing to a memory location.\n\n```python\nuser_name = \"Alya\"      # String\nxp_points = 1250        # Integer\naccuracy = 98.5         # Float\nis_alter_ego = True     # Boolean\n```\n\n### Key Takeaways\n- **Immutability**: certain types like Python `string` and `tuple` cannot be mutated in place.\n- **Dynamic vs Static Typing**: Python checks types at runtime, while TypeScript/Java check at compile time.",
                            'has_playground' => true,
                            'playground_html' => "<div class=\"card\">\n  <h2>Variable Inspector</h2>\n  <pre id=\"out\"></pre>\n</div>",
                            'playground_css' => "body{font-family:sans-serif;background:#0a0a0f;color:#f5f5f7;padding:24px}.card{border:1px solid #e10600;border-radius:16px;padding:18px;background:#14141c}",
                            'playground_js' => "const learner = { name: 'AlterEgo', xp: 120, active: true };\ndocument.getElementById('out').textContent = JSON.stringify(learner, null, 2);",
                        ],
                        [
                            'slug' => 'percabangan-dan-perulangan',
                            'title_id' => 'Percabangan & Perulangan Efisien',
                            'title_en' => 'Conditionals & Efficient Loops',
                            'content_id' => "## Mengendalikan Arah Program\n\nPercabangan (`if / elif / else`) membuat program mengambil keputusan, sementara perulangan (`for`, `while`) mengotomatiskan tugas berulang.\n\n```python\nfor level in range(1, 6):\n    badge = 'Pro' if level >= 4 else 'Starter'\n    print(f'Level {level}: {badge}')\n```\n\nHindari nested loop berlebihan jika bisa diganti dengan lookup dictionary `O(1)`!",
                            'content_en' => "## Controlling Program Flow\n\nConditionals (`if / elif / else`) let programs make decisions, while loops (`for`, `while`) automate repetitive tasks.\n\n```python\nfor level in range(1, 6):\n    badge = 'Pro' if level >= 4 else 'Starter'\n    print(f'Level {level}: {badge}')\n```\n\nAvoid unnecessary nested loops when an `O(1)` dictionary lookup works!",
                        ],
                    ],
                ],
                [
                    'title_id' => 'Struktur Data & Analisis Big-O',
                    'title_en' => 'Data Structures & Big-O Analysis',
                    'description_id' => 'Memilih struktur data yang tepat untuk performa tinggi.',
                    'description_en' => 'Choosing the right data structure for high performance.',
                    'lessons' => [
                        [
                            'slug' => 'array-list-dan-hash-map',
                            'title_id' => 'Array, Hash Map, dan Stack',
                            'title_en' => 'Arrays, Hash Maps, and Stacks',
                            'content_id' => "## Memilih Struktur Data\n\n| Struktur Data | Akses | Pencarian | Kasus Pakai |\n|---|---|---|---|\n| Array / List | O(1) | O(n) | Urutan data indeks |\n| Hash Map / Dict | O(1) | O(1) | Pasangan key-value |\n| Stack (LIFO) | O(1) | O(n) | Undo/Redo & call stack |",
                            'content_en' => "## Choosing Data Structures\n\n| Data Structure | Access | Search | Use Case |\n|---|---|---|---|\n| Array / List | O(1) | O(n) | Indexed sequences |\n| Hash Map / Dict | O(1) | O(1) | Key-value lookup |\n| Stack (LIFO) | O(1) | O(n) | Undo/Redo & call stack |",
                        ],
                        [
                            'slug' => 'rekursi-dan-big-o',
                            'title_id' => 'Rekursi & Notasi Big-O',
                            'title_en' => 'Recursion & Big-O Notation',
                            'content_id' => "## Mengukur Efisiensi Algoritma\n\nNotasi **Big-O** mengukur bagaimana waktu eksekusi tumbuh seiring ukuran input `n`.\n\n- `O(1)`: Konstan (akses indeks array)\n- `O(log n)`: Logaritmik (Binary Search)\n- `O(n)`: Linear (satu loop)\n- `O(n^2)`: Kuadratik (nested loop)",
                            'content_en' => "## Measuring Algorithm Efficiency\n\n**Big-O** notation measures how execution time grows as input size `n` increases.\n\n- `O(1)`: Constant (array index access)\n- `O(log n)`: Logarithmic (Binary Search)\n- `O(n)`: Linear (single loop)\n- `O(n^2)`: Quadratic (nested loop)",
                        ],
                    ],
                ],
            ],
            'quizzes' => [
                'standard' => [
                    'title_id' => 'Kuis Dasar Pemrograman',
                    'title_en' => 'Programming Fundamentals Quiz',
                    'description_id' => 'Uji pemahaman logika variabel, loop, dan struktur data dasar.',
                    'description_en' => 'Test your grasp of variables, loops, and core data structures.',
                    'questions' => [
                        $this->qMcq('Tipe data apa yang paling tepat untuk menyimpan status aktif/nonaktif?', 'Which data type best represents an active/inactive flag?', [
                            ['id' => 'Boolean', 'en' => 'Boolean', 'correct' => true],
                            ['id' => 'Float', 'en' => 'Float', 'correct' => false],
                            ['id' => 'Array', 'en' => 'Array', 'correct' => false],
                            ['id' => 'Char', 'en' => 'Char', 'correct' => false],
                        ], 'Boolean hanya memiliki dua nilai logis: true atau false.', 'Boolean holds two logical states: true or false.'),
                        $this->qMcq('Struktur data yang menerapkan prinsip LIFO (Last In, First Out) adalah...', 'Which data structure follows LIFO (Last In, First Out)?', [
                            ['id' => 'Queue', 'en' => 'Queue', 'correct' => false],
                            ['id' => 'Stack', 'en' => 'Stack', 'correct' => true],
                            ['id' => 'Linked List', 'en' => 'Linked List', 'correct' => false],
                            ['id' => 'Tree', 'en' => 'Tree', 'correct' => false],
                        ], 'Stack mengeluarkan elemen terakhir yang masuk terlebih dahulu.', 'A Stack pops the most recently pushed element first.'),
                        $this->qTf('Kompleksitas akses elemen berdasarkan indeks pada Array adalah O(1).', 'Accessing an Array element by index has O(1) time complexity.', true, 'Alamat memori dihitung langsung dari indeks dasar.', 'Memory address is computed directly from base offset + index.'),
                        $this->qMcq('Apa output dari `10 % 3` dalam bahasa pemrograman umum?', 'What is the output of `10 % 3` in common programming languages?', [
                            ['id' => '3', 'en' => '3', 'correct' => false],
                            ['id' => '1', 'en' => '1', 'correct' => true],
                            ['id' => '0', 'en' => '0', 'correct' => false],
                            ['id' => '3.33', 'en' => '3.33', 'correct' => false],
                        ], 'Operator modulo (%) mengembalikan sisa hasil bagi: 10 dibagi 3 sisa 1.', 'Modulo (%) returns the remainder: 10 divided by 3 leaves 1.'),
                        $this->qTf('Infinite loop terjadi jika kondisi berhenti perulangan tidak pernah terpenuhi.', 'An infinite loop occurs when the loop exit condition is never met.', true, 'Pastikan variabel kondisi berubah menuju kondisi berhenti.', 'Ensure the loop variable progresses toward termination.'),
                        $this->qMcq('Struktur data manakah yang ideal untuk mencari nilai berdasarkan kunci unik secara cepat?', 'Which data structure is ideal for fast lookup by a unique key?', [
                            ['id' => 'Hash Map / Dictionary', 'en' => 'Hash Map / Dictionary', 'correct' => true],
                            ['id' => 'Stack', 'en' => 'Stack', 'correct' => false],
                            ['id' => 'Queue', 'en' => 'Queue', 'correct' => false],
                            ['id' => 'Binary Heap', 'en' => 'Binary Heap', 'correct' => false],
                        ], 'Hash Map menawarkan rata-rata pencarian O(1).', 'Hash Maps provide average O(1) lookup time.'),
                        $this->qShort('Tuliskan singkatan prinsip antrian (First In, First Out) dalam 4 huruf:', 'Write the 4-letter acronym for First In, First Out:', 'FIFO', 'Queue menggunakan prinsip FIFO.', 'Queues operate on FIFO.'),
                        $this->qMcq('Fungsi yang memanggil dirinya sendiri disebut...', 'A function that calls itself is called...', [
                            ['id' => 'Iterasi', 'en' => 'Iteration', 'correct' => false],
                            ['id' => 'Rekursi', 'en' => 'Recursion', 'correct' => true],
                            ['id' => 'Polimorfisme', 'en' => 'Polymorphism', 'correct' => false],
                            ['id' => 'Enkapsulasi', 'en' => 'Encapsulation', 'correct' => false],
                        ], 'Rekursi memecah masalah menjadi sub-masalah serupa hingga mencapai base case.', 'Recursion breaks a problem into smaller self-similar subproblems until a base case.'),
                        $this->qTf('Binary Search dapat digunakan langsung pada array yang belum terurut.', 'Binary Search works directly on an unsorted array.', false, 'Binary Search mensyaratkan data dalam keadaan terurut.', 'Binary Search requires sorted input data.'),
                        $this->qShort('Kata kunci di Python untuk mendefinisikan fungsi adalah...', 'The Python keyword used to define a function is...', 'def', 'Python menggunakan kata kunci `def`.', 'Python uses the `def` keyword.'),
                    ],
                ],
                'alter_ego' => [
                    'title_id' => 'Tantangan Alter Ego: Kompleksitas & Algoritma',
                    'title_en' => 'Alter Ego Challenge: Complexity & Algorithms',
                    'description_id' => 'Mode lanjutan dengan XP ganda! Uji ketajaman analisis algoritma Anda.',
                    'description_en' => 'Advanced mode with 2x XP! Prove your algorithmic mastery.',
                    'questions' => [
                        $this->qMcq('Berapa kompleksitas waktu Binary Search pada array terurut berukuran N?', 'What is the time complexity of Binary Search on a sorted array of size N?', [
                            ['id' => 'O(n)', 'en' => 'O(n)', 'correct' => false],
                            ['id' => 'O(log n)', 'en' => 'O(log n)', 'correct' => true],
                            ['id' => 'O(n log n)', 'en' => 'O(n log n)', 'correct' => false],
                            ['id' => 'O(1)', 'en' => 'O(1)', 'correct' => false],
                        ], 'Setiap langkah membagi ruang pencarian menjadi dua.', 'Each step halves the remaining search space.'),
                        $this->qMcq('Algoritma Merge Sort memiliki kompleksitas kasus terburuk...', 'Merge Sort has a worst-case time complexity of...', [
                            ['id' => 'O(n^2)', 'en' => 'O(n^2)', 'correct' => false],
                            ['id' => 'O(n log n)', 'en' => 'O(n log n)', 'correct' => true],
                            ['id' => 'O(n)', 'en' => 'O(n)', 'correct' => false],
                            ['id' => 'O(2^n)', 'en' => 'O(2^n)', 'correct' => false],
                        ], 'Merge Sort membelah array log(n) kali dan menggabungkan n elemen.', 'Merge Sort splits log(n) times and merges n elements per level.'),
                        $this->qTf('Rekursi tanpa base case akan memicu Stack Overflow.', 'Recursion without a base case triggers a Stack Overflow.', true, 'Setiap pemanggilan menambah frame di call stack hingga memori habis.', 'Each call pushes a stack frame until stack memory is exhausted.'),
                        $this->qMcq('Manakah yang merupakan algoritma pencarian jalur terpendek pada graf berbobot non-negatif?', 'Which algorithm finds shortest paths in a non-negative weighted graph?', [
                            ['id' => 'Dijkstra', 'en' => 'Dijkstra', 'correct' => true],
                            ['id' => 'Bubble Sort', 'en' => 'Bubble Sort', 'correct' => false],
                            ['id' => 'Kadane', 'en' => 'Kadane', 'correct' => false],
                            ['id' => 'Fisher-Yates', 'en' => 'Fisher-Yates', 'correct' => false],
                        ], 'Algoritma Dijkstra menggunakan priority queue untuk jarak terpendek.', 'Dijkstra uses a priority queue to greedily expand shortest paths.'),
                        $this->qShort('Teknik menyimpan hasil sub-masalah agar tidak dihitung ulang disebut...', 'The technique of caching subproblem results to avoid recomputation is...', 'memoization', 'Memoization mempercepat algoritma Dynamic Programming.', 'Memoization speeds up Dynamic Programming.'),
                        $this->qMcq('Kompleksitas ruang dari rekursi faktorial `fact(n)` tanpa tail-call optimization adalah...', 'Space complexity of recursive `fact(n)` without tail-call optimization is...', [
                            ['id' => 'O(1)', 'en' => 'O(1)', 'correct' => false],
                            ['id' => 'O(n)', 'en' => 'O(n)', 'correct' => true],
                            ['id' => 'O(log n)', 'en' => 'O(log n)', 'correct' => false],
                            ['id' => 'O(n^2)', 'en' => 'O(n^2)', 'correct' => false],
                        ], 'Terdapat n stack frame aktif secara bersamaan.', 'There are n active frames on the call stack.'),
                        $this->qTf('Traversal BFS (Breadth-First Search) pada graf secara standar menggunakan Queue.', 'Standard BFS (Breadth-First Search) uses a Queue.', true, 'Queue menjaga urutan level demi level.', 'A Queue preserves level-order traversal.'),
                        $this->qMcq('Jika dua loop bersarang masing-masing berjalan N kali, kompleksitasnya adalah...', 'If two nested loops each run N times, the complexity is...', [
                            ['id' => 'O(2n)', 'en' => 'O(2n)', 'correct' => false],
                            ['id' => 'O(n^2)', 'en' => 'O(n^2)', 'correct' => true],
                            ['id' => 'O(log n)', 'en' => 'O(log n)', 'correct' => false],
                            ['id' => 'O(n!)', 'en' => 'O(n!)', 'correct' => false],
                        ], 'N * N operasi menghasilkan O(n^2).', 'N * N iterations yield O(n^2).'),
                        $this->qShort('Struktur data pohon biner di mana anak kiri < root < anak kanan disingkat...', 'A binary tree where left child < root < right child is abbreviated...', 'BST', 'Binary Search Tree (BST).', 'Binary Search Tree (BST).'),
                        $this->qTf('Pendekatan Greedy selalu menjamin solusi optimal global untuk semua jenis masalah.', 'A Greedy approach always guarantees the global optimum for every problem.', false, 'Banyak masalah seperti 0/1 Knapsack memerlukan Dynamic Programming.', 'Problems like 0/1 Knapsack require Dynamic Programming.'),
                    ],
                ],
            ],
            'deck' => [
                'title_id' => 'Kartu Kilat Algoritma & Struktur Data',
                'title_en' => 'Algorithms & Data Structures Flashcards',
                'description_id' => '20 kartu konsep inti pemrograman untuk latihan spaced repetition.',
                'description_en' => '20 core programming concept cards for spaced repetition.',
                'cards' => [
                    ['front_id' => 'Apa itu Variabel?', 'front_en' => 'What is a Variable?', 'back_id' => 'Wadah bernama di memori untuk menyimpan nilai yang bisa dibaca atau diubah.', 'back_en' => 'A named memory container storing a value that can be read or updated.', 'code' => 'xp = 100'],
                    ['front_id' => 'Perbedaan == dan === di JS', 'front_en' => 'Difference between == and === in JS', 'back_id' => '== membandingkan nilai dengan koersi tipe; === membandingkan nilai dan tipe secara ketat.', 'back_en' => '== compares with type coercion; === checks both value and strict type.', 'code' => "'5' === 5 // false"],
                    ['front_id' => 'Apa itu Kompleksitas O(1)?', 'front_en' => 'What is O(1) Complexity?', 'back_id' => 'Waktu eksekusi konstan yang tidak bergantung pada ukuran input.', 'back_en' => 'Constant execution time independent of input size.', 'code' => 'arr[0]'],
                    ['front_id' => 'Prinsip Stack', 'front_en' => 'Stack Principle', 'back_id' => 'LIFO: Elemen terakhir yang masuk adalah yang pertama keluar.', 'back_en' => 'LIFO: Last In, First Out.', 'code' => 'stack.push(x); stack.pop();'],
                    ['front_id' => 'Prinsip Queue', 'front_en' => 'Queue Principle', 'back_id' => 'FIFO: Elemen pertama yang masuk adalah yang pertama keluar.', 'back_en' => 'FIFO: First In, First Out.', 'code' => null],
                    ['front_id' => 'Base Case pada Rekursi', 'front_en' => 'Base Case in Recursion', 'back_id' => 'Kondisi penghenti yang mencegah fungsi memanggil dirinya selamanya.', 'back_en' => 'The termination condition preventing infinite recursive calls.', 'code' => 'if n <= 1: return 1'],
                    ['front_id' => 'Binary Search Syarat Utama', 'front_en' => 'Binary Search Prerequisite', 'back_id' => 'Koleksi data harus dalam kondisi terurut (sorted).', 'back_en' => 'The collection must be sorted.', 'code' => null],
                    ['front_id' => 'Hash Map Lookup Rata-rata', 'front_en' => 'Average Hash Map Lookup', 'back_id' => 'O(1) berkat fungsi hash yang memetakan key ke indeks bucket.', 'back_en' => 'O(1) thanks to a hash function mapping keys to bucket indices.', 'code' => null],
                    ['front_id' => 'Scope Lokal vs Global', 'front_en' => 'Local vs Global Scope', 'back_id' => 'Lokal hanya hidup di dalam fungsi/blok; global dapat diakses di seluruh modul.', 'back_en' => 'Local lives inside a function/block; global is accessible module-wide.', 'code' => null],
                    ['front_id' => 'Pure Function', 'front_en' => 'Pure Function', 'back_id' => 'Fungsi tanpa efek samping yang selalu menghasilkan output sama untuk input yang sama.', 'back_en' => 'A side-effect-free function returning the same output for identical inputs.', 'code' => 'const add = (a, b) => a + b;'],
                    ['front_id' => 'Big-O Bubble Sort (Worst)', 'front_en' => 'Bubble Sort Worst Big-O', 'back_id' => 'O(n^2) karena membandingkan pasangan berulang kali.', 'back_en' => 'O(n^2) due to repeated adjacent swaps.', 'code' => null],
                    ['front_id' => 'Big-O Merge Sort', 'front_en' => 'Merge Sort Big-O', 'back_id' => 'O(n log n) pada kasus terbaik, rata-rata, dan terburuk.', 'back_en' => 'O(n log n) across best, average, and worst cases.', 'code' => null],
                    ['front_id' => 'BFS vs DFS', 'front_en' => 'BFS vs DFS', 'back_id' => 'BFS melebar per level (Queue); DFS menelusuri sedalam mungkin (Stack/Rekursi).', 'back_en' => 'BFS explores level by level (Queue); DFS goes deep first (Stack/Recursion).', 'code' => null],
                    ['front_id' => 'Dynamic Programming', 'front_en' => 'Dynamic Programming', 'back_id' => 'Memecah masalah menjadi sub-masalah tumpang tindih dan menyimpan hasilnya.', 'back_en' => 'Breaking problems into overlapping subproblems and caching results.', 'code' => null],
                    ['front_id' => 'Immutability', 'front_en' => 'Immutability', 'back_id' => 'Data tidak diubah langsung; modifikasi menghasilkan salinan baru.', 'back_en' => 'Data is not mutated directly; changes produce a new copy.', 'code' => 'const next = [...arr, 4];'],
                    ['front_id' => 'Dry Principle (DRY)', 'front_en' => 'DRY Principle', 'back_id' => 'Don\'t Repeat Yourself: hindari duplikasi logika dengan fungsi atau modul.', 'back_en' => 'Don\'t Repeat Yourself: extract shared logic into reusable functions.', 'code' => null],
                    ['front_id' => 'Callback Function', 'front_en' => 'Callback Function', 'back_id' => 'Fungsi yang dikirim sebagai argumen untuk dieksekusi oleh fungsi lain.', 'back_en' => 'A function passed as an argument to be invoked by another function.', 'code' => 'items.map(fn)'],
                    ['front_id' => 'Time vs Space Complexity', 'front_en' => 'Time vs Space Complexity', 'back_id' => 'Time mengukur durasi/operasi; Space mengukur kebutuhan memori tambahan.', 'back_en' => 'Time measures operations; Space measures extra memory consumption.', 'code' => null],
                    ['front_id' => 'Two Pointers Pattern', 'front_en' => 'Two Pointers Pattern', 'back_id' => 'Menggunakan dua indeks yang bergerak bersamaan untuk mengurangi loop bersarang.', 'back_en' => 'Using two indices traversing together to eliminate nested loops.', 'code' => null],
                    ['front_id' => 'Unit Testing', 'front_en' => 'Unit Testing', 'back_id' => 'Pengujian otomatis untuk memverifikasi perilaku satu fungsi/unit terkecil kode.', 'back_en' => 'Automated tests verifying the behavior of an isolated unit of code.', 'code' => null],
                ],
            ],
        ];
    }

    private function webCourse(int $catId, int $teacherId): array
    {
        return [
            'category_id' => $catId,
            'teacher_id' => $teacherId,
            'slug' => 'arsitektur-web-modern',
            'title_id' => 'Arsitektur Web Modern: HTML, CSS & JS',
            'title_en' => 'Modern Web Architecture: HTML, CSS & JS',
            'subtitle_id' => 'Rancang UI glassmorphism responsif dan interaktif langsung di Code Playground.',
            'subtitle_en' => 'Design responsive, interactive glassmorphism UIs directly in the Code Playground.',
            'description_id' => 'Pelajari HTML semantik, CSS Grid & Flexbox, animasi modern, manipulasi DOM JavaScript, dan keamanan sandbox browser.',
            'description_en' => 'Learn semantic HTML, CSS Grid & Flexbox, modern animations, JavaScript DOM manipulation, and browser sandbox security.',
            'level' => 'beginner',
            'thumbnail' => 'globe',
            'is_featured' => true,
            'estimated_hours' => 8,
            'rating_avg' => 4.95,
            'students_count' => 112,
            'modules' => [
                [
                    'title_id' => 'HTML Semantik & Tata Letak CSS Modern',
                    'title_en' => 'Semantic HTML & Modern CSS Layout',
                    'description_id' => 'Membangun struktur aksesibel dan layout Grid/Flexbox yang presisi.',
                    'description_en' => 'Building accessible structures and crisp Grid/Flexbox layouts.',
                    'lessons' => [
                        [
                            'slug' => 'html-semantik-dan-aksesibilitas',
                            'title_id' => 'HTML Semantik & Aksesibilitas (a11y)',
                            'title_en' => 'Semantic HTML & Accessibility (a11y)',
                            'content_id' => "## Struktur Bermakna\n\nTag semantik seperti `<header>`, `<nav>`, `<main>`, `<article>`, dan `<footer>` membantu pembaca layar (screen reader) dan mesin pencari memahami hierarki halaman.\n\n```html\n<main>\n  <article aria-labelledby=\"post-title\">\n    <h1 id=\"post-title\">AlterEgo Web Lab</h1>\n    <button type=\"button\" aria-label=\"Toggle Alter Mode\">Switch</button>\n  </article>\n</main>\n```",
                            'content_en' => "## Meaningful Markup\n\nSemantic tags such as `<header>`, `<nav>`, `<main>`, `<article>`, and `<footer>` help screen readers and search engines understand page hierarchy.\n\n```html\n<main>\n  <article aria-labelledby=\"post-title\">\n    <h1 id=\"post-title\">AlterEgo Web Lab</h1>\n    <button type=\"button\" aria-label=\"Toggle Alter Mode\">Switch</button>\n  </article>\n</main>\n```",
                            'has_playground' => true,
                            'playground_html' => "<main class=\"glass-box\">\n  <span class=\"pill\">ALTEREGO LAB</span>\n  <h1>Dual-Identity Card</h1>\n  <p>Edit HTML/CSS/JS to customize this glass card.</p>\n  <button id=\"flipBtn\">Activate Alter Ego</button>\n</main>",
                            'playground_css' => "body{margin:0;min-height:100vh;display:grid;place-items:center;background:#0a0a0f;color:#f5f5f7;font-family:system-ui}\n.glass-box{padding:28px;border-radius:24px;background:rgba(255,255,255,.06);border:1px solid rgba(225,6,0,.45);backdrop-filter:blur(16px);max-width:340px;text-align:center;transition:.3s}\n.glass-box.alter{border-color:#ff3b30;box-shadow:0 0 40px rgba(225,6,0,.35);transform:scale(1.03)}\n.pill{font-size:11px;letter-spacing:.2em;color:#ff3b30;font-weight:700}\nbutton{margin-top:12px;padding:10px 18px;border:0;border-radius:999px;background:#e10600;color:#fff;font-weight:600;cursor:pointer}",
                            'playground_js' => "document.getElementById('flipBtn').addEventListener('click', () => {\n  document.querySelector('.glass-box').classList.toggle('alter');\n});",
                        ],
                        [
                            'slug' => 'flexbox-grid-dan-glassmorphism',
                            'title_id' => 'Flexbox, CSS Grid & Efek Glassmorphism',
                            'title_en' => 'Flexbox, CSS Grid & Glassmorphism',
                            'content_id' => "## Menggabungkan Grid dan Backdrop Filter\n\nGlassmorphism mengombinasikan latar semi-transparan, `backdrop-filter: blur(18px)`, dan border tipis.\n\n```css\n.alter-card {\n  background: rgba(255, 255, 255, 0.06);\n  backdrop-filter: blur(18px);\n  border: 1px solid rgba(255, 255, 255, 0.14);\n  border-radius: 1.5rem;\n}\n```",
                            'content_en' => "## Combining Grid and Backdrop Filter\n\nGlassmorphism blends translucent surfaces, `backdrop-filter: blur(18px)`, and subtle hairline borders.\n\n```css\n.alter-card {\n  background: rgba(255, 255, 255, 0.06);\n  backdrop-filter: blur(18px);\n  border: 1px solid rgba(255, 255, 255, 0.14);\n  border-radius: 1.5rem;\n}\n```",
                            'has_playground' => true,
                            'playground_html' => "<div class=\"grid\">\n  <div class=\"tile\">01 • Grid</div>\n  <div class=\"tile accent\">02 • Alter</div>\n  <div class=\"tile\">03 • Blur</div>\n</div>",
                            'playground_css' => "body{background:#0a0a0f;color:#fff;font-family:sans-serif;padding:20px}\n.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}\n.tile{padding:24px;border-radius:18px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);text-align:center}\n.accent{background:#e10600;border-color:#ff3b30;font-weight:700}",
                            'playground_js' => "console.log('Grid ready');",
                        ],
                    ],
                ],
                [
                    'title_id' => 'JavaScript Interaktif & Fetch API',
                    'title_en' => 'Interactive JavaScript & Fetch API',
                    'description_id' => 'Event delegation, async/await, dan manajemen state DOM.',
                    'description_en' => 'Event delegation, async/await, and DOM state management.',
                    'lessons' => [
                        [
                            'slug' => 'dom-events-dan-state',
                            'title_id' => 'DOM Manipulation & Event Delegation',
                            'title_en' => 'DOM Manipulation & Event Delegation',
                            'content_id' => "## Event Delegation\n\nDaripada memasang event listener pada 100 tombol secara terpisah, pasang satu listener pada parent container menggunakan `event.target.closest()`.",
                            'content_en' => "## Event Delegation\n\nInstead of attaching 100 separate button listeners, attach a single listener to the parent container using `event.target.closest()`.",
                        ],
                        [
                            'slug' => 'async-await-dan-fetch',
                            'title_id' => 'Async/Await & Konsumsi JSON API',
                            'title_en' => 'Async/Await & JSON API Consumption',
                            'content_id' => "## Pola Async Modern\n\n```js\nasync function loadCourse(slug) {\n  const res = await fetch(`/api/courses/\${slug}`);\n  if (!res.ok) throw new Error('Network error');\n  return await res.json();\n}\n```",
                            'content_en' => "## Modern Async Patterns\n\n```js\nasync function loadCourse(slug) {\n  const res = await fetch(`/api/courses/\${slug}`);\n  if (!res.ok) throw new Error('Network error');\n  return await res.json();\n}\n```",
                        ],
                    ],
                ],
            ],
            'quizzes' => [
                'standard' => [
                    'title_id' => 'Kuis Web Development',
                    'title_en' => 'Web Development Quiz',
                    'description_id' => 'Uji kemampuan HTML semantik, CSS modern, dan JavaScript DOM.',
                    'description_en' => 'Test your skills in semantic HTML, modern CSS, and JS DOM.',
                    'questions' => [
                        $this->qMcq('Elemen HTML5 mana yang paling tepat untuk konten utama unik di halaman?', 'Which HTML5 element best represents the unique main content of a page?', [
                            ['id' => '<section>', 'en' => '<section>', 'correct' => false],
                            ['id' => '<main>', 'en' => '<main>', 'correct' => true],
                            ['id' => '<aside>', 'en' => '<aside>', 'correct' => false],
                            ['id' => '<div>', 'en' => '<div>', 'correct' => false],
                        ], '<main> menandai konten inti dokumen.', '<main> identifies the primary content landmark.'),
                        $this->qMcq('Properti CSS apa yang menghasilkan efek kaca buram di belakang elemen?', 'Which CSS property creates a frosted-glass blur behind an element?', [
                            ['id' => 'filter: blur()', 'en' => 'filter: blur()', 'correct' => false],
                            ['id' => 'backdrop-filter: blur()', 'en' => 'backdrop-filter: blur()', 'correct' => true],
                            ['id' => 'box-shadow', 'en' => 'box-shadow', 'correct' => false],
                            ['id' => 'mix-blend-mode', 'en' => 'mix-blend-mode', 'correct' => false],
                        ], 'backdrop-filter memburamkan latar belakang di balik elemen transparan.', 'backdrop-filter blurs the area behind a translucent element.'),
                        $this->qTf('Flexbox dirancang terutama untuk tata letak 1 dimensi (baris atau kolom).', 'Flexbox is primarily designed for 1-dimensional layouts (row or column).', true, 'Sementara CSS Grid unggul pada layout 2 dimensi.', 'CSS Grid excels at 2-dimensional layouts.'),
                        $this->qShort('Tuliskan nama metode JS untuk memilih satu elemen berdasarkan CSS selector:', 'Write the JS method name to select a single element by CSS selector:', 'querySelector', 'document.querySelector() mengembalikan elemen pertama yang cocok.', 'document.querySelector() returns the first matching element.'),
                        $this->qMcq('Atribut `sandbox` pada `<iframe>` digunakan untuk...', 'The `sandbox` attribute on an `<iframe>` is used to...', [
                            ['id' => 'Mempercepat GPU', 'en' => 'Accelerate GPU rendering', 'correct' => false],
                            ['id' => 'Membatasi hak istimewa skrip & form demi keamanan', 'en' => 'Restrict script and form privileges for security', 'correct' => true],
                            ['id' => 'Mengaktifkan audio otomatis', 'en' => 'Enable audio autoplay', 'correct' => false],
                            ['id' => 'Menghapus CSS global', 'en' => 'Reset global CSS', 'correct' => false],
                        ], 'Sandbox mengisolasi konten iframe agar tidak mengakses parent DOM.', 'Sandbox isolates iframe execution from the parent DOM.'),
                        $this->qTf('`const` di JavaScript membuat isi properti objek tidak bisa diubah sama sekali.', 'In JavaScript, `const` makes an object\'s properties completely immutable.', false, '`const` mencegah reassignment referensi, bukan mutasi properti internal.', '`const` prevents reassigning the binding, not mutating object properties.'),
                        $this->qMcq('Kode status HTTP 404 menandakan...', 'HTTP status code 404 indicates...', [
                            ['id' => 'Server Error', 'en' => 'Server Error', 'correct' => false],
                            ['id' => 'Not Found', 'en' => 'Not Found', 'correct' => true],
                            ['id' => 'Unauthorized', 'en' => 'Unauthorized', 'correct' => false],
                            ['id' => 'Created', 'en' => 'Created', 'correct' => false],
                        ], '404 berarti resource tidak ditemukan di server.', '404 means the requested resource was not found.'),
                        $this->qShort('Singkatan dari Document Object Model adalah...', 'The acronym for Document Object Model is...', 'DOM', 'DOM merepresentasikan dokumen HTML sebagai pohon objek.', 'The DOM represents HTML as a tree of objects.'),
                        $this->qTf('Atribut `alt` pada tag `<img>` penting untuk pembaca layar dan saat gambar gagal dimuat.', 'The `alt` attribute on `<img>` is essential for screen readers and broken images.', true, 'Aksesibilitas web mewajibkan alt text yang bermakna.', 'Web accessibility requires meaningful alt text.'),
                        $this->qMcq('Metode `fetch()` di JavaScript mengembalikan objek...', 'JavaScript\'s `fetch()` returns a...', [
                            ['id' => 'Promise', 'en' => 'Promise', 'correct' => true],
                            ['id' => 'Array', 'en' => 'Array', 'correct' => false],
                            ['id' => 'String', 'en' => 'String', 'correct' => false],
                            ['id' => 'Symbol', 'en' => 'Symbol', 'correct' => false],
                        ], 'fetch() bersifat asynchronous dan mengembalikan Promise.', 'fetch() is asynchronous and returns a Promise.'),
                    ],
                ],
                'alter_ego' => [
                    'title_id' => 'Tantangan Alter Ego: Arsitektur Browser & Performa',
                    'title_en' => 'Alter Ego Challenge: Browser Architecture & Perf',
                    'description_id' => 'Tantangan tingkat lanjut seputar Event Loop, CSP, dan Critical Rendering Path.',
                    'description_en' => 'Advanced challenge on Event Loop, CSP, and Critical Rendering Path.',
                    'questions' => [
                        $this->qMcq('Dalam JavaScript Event Loop, antrian mana yang dieksekusi lebih dulu setelah Call Stack kosong?', 'In the JS Event Loop, which queue drains first once the Call Stack is empty?', [
                            ['id' => 'Macrotask / Callback Queue (setTimeout)', 'en' => 'Macrotask Queue (setTimeout)', 'correct' => false],
                            ['id' => 'Microtask Queue (Promise.then)', 'en' => 'Microtask Queue (Promise.then)', 'correct' => true],
                            ['id' => 'Animation Frame Queue', 'en' => 'Animation Frame Queue', 'correct' => false],
                            ['id' => 'Network IO Queue', 'en' => 'Network IO Queue', 'correct' => false],
                        ], 'Microtask queue selalu dikosongkan sebelum macrotask berikutnya.', 'The microtask queue always drains before the next macrotask.'),
                        $this->qMcq('Properti CSS mana yang paling aman dianimasikan di compositor thread tanpa memicu Layout/Reflow?', 'Which CSS property animates on the compositor without triggering Layout/Reflow?', [
                            ['id' => 'width & height', 'en' => 'width & height', 'correct' => false],
                            ['id' => 'transform & opacity', 'en' => 'transform & opacity', 'correct' => true],
                            ['id' => 'top & left', 'en' => 'top & left', 'correct' => false],
                            ['id' => 'margin-top', 'en' => 'margin-top', 'correct' => false],
                        ], 'transform dan opacity berjalan langsung di GPU compositor.', 'transform and opacity run directly on the GPU compositor.'),
                        $this->qTf('Media query `prefers-reduced-motion: reduce` membantu pengguna yang sensitif terhadap animasi berat.', 'The `prefers-reduced-motion: reduce` media query respects users sensitive to heavy motion.', true, 'Standar aksesibilitas modern menghormati preferensi gerak sistem.', 'Modern accessibility respects OS motion preferences.'),
                        $this->qShort('Header HTTP keamanan untuk mencegah eksekusi skrip inline berbahaya disingkat...', 'The security HTTP header that restricts script sources to prevent XSS is abbreviated...', 'CSP', 'Content-Security-Policy (CSP).', 'Content-Security-Policy (CSP).'),
                        $this->qMcq('Untuk menyetel teks murni ke elemen DOM secara aman dari injeksi HTML/XSS, gunakan...', 'To safely insert plain text into a DOM element without HTML/XSS injection, use...', [
                            ['id' => 'innerHTML', 'en' => 'innerHTML', 'correct' => false],
                            ['id' => 'textContent', 'en' => 'textContent', 'correct' => true],
                            ['id' => 'outerHTML', 'en' => 'outerHTML', 'correct' => false],
                            ['id' => 'insertAdjacentHTML', 'en' => 'insertAdjacentHTML', 'correct' => false],
                        ], 'textContent tidak mem-parsing tag HTML.', 'textContent treats input strictly as text, never HTML.'),
                        $this->qTf('Atribut `<script defer>` mengunduh skrip secara paralel dan mengeksekusinya setelah HTML selesai di-parse.', '`<script defer>` downloads scripts in parallel and executes after HTML parsing finishes.', true, 'defer mempertahankan urutan eksekusi dan tidak memblokir parser.', 'defer preserves script order without blocking HTML parsing.'),
                        $this->qMcq('API browser untuk membuat canvas audio visualizer frekuensi real-time adalah...', 'Which browser API powers a real-time frequency audio visualizer?', [
                            ['id' => 'Web Audio API (AnalyserNode)', 'en' => 'Web Audio API (AnalyserNode)', 'correct' => true],
                            ['id' => 'Beacon API', 'en' => 'Beacon API', 'correct' => false],
                            ['id' => 'IndexedDB', 'en' => 'IndexedDB', 'correct' => false],
                            ['id' => 'BroadcastChannel', 'en' => 'BroadcastChannel', 'correct' => false],
                        ], 'AnalyserNode menyediakan data FFT frekuensi/waktu secara real-time.', 'AnalyserNode exposes real-time FFT frequency data.'),
                        $this->qShort('Teknik menunda pemuatan gambar hingga mendekati viewport disebut ... loading.', 'Deferring image loading until near the viewport is called ... loading.', 'lazy', 'loading="lazy" menghemat bandwidth awal.', 'loading="lazy" reduces initial bandwidth.'),
                        $this->qTf('`localStorage` terhapus otomatis ketika tab browser ditutup.', '`localStorage` is automatically cleared when the browser tab closes.', false, 'Itu perilaku `sessionStorage`; `localStorage` persisten antar sesi.', 'That is `sessionStorage`; `localStorage` persists across sessions.'),
                        $this->qMcq('Dalam ARIA, atribut apa yang mengumumkan perubahan konten dinamis kepada screen reader?', 'In ARIA, which attribute announces dynamic content updates to screen readers?', [
                            ['id' => 'aria-live', 'en' => 'aria-live', 'correct' => true],
                            ['id' => 'aria-hidden', 'en' => 'aria-hidden', 'correct' => false],
                            ['id' => 'aria-controls', 'en' => 'aria-controls', 'correct' => false],
                            ['id' => 'aria-disabled', 'en' => 'aria-disabled', 'correct' => false],
                        ], 'aria-live="polite" memberi tahu screen reader saat ada pembaruan.', 'aria-live="polite" notifies assistive tech on updates.'),
                    ],
                ],
            ],
            'deck' => [
                'title_id' => 'Kartu Kilat Web Development Modern',
                'title_en' => 'Modern Web Development Flashcards',
                'description_id' => '20 konsep penting HTML, CSS, JavaScript, dan Web API.',
                'description_en' => '20 essential HTML, CSS, JavaScript, and Web API concepts.',
                'cards' => $this->buildGenericCards([
                    ['Tag HTML5 Semantik', 'Semantic HTML5 Tags', 'Tag yang mendeskripsikan makna konten seperti <header>, <main>, <article>, dan <nav>.', 'Tags describing content meaning such as <header>, <main>, <article>, and <nav>.', '<main><article>...</article></main>'],
                    ['Box Model CSS', 'CSS Box Model', 'Lapisan elemen dari dalam ke luar: Content -> Padding -> Border -> Margin.', 'Element layers from inside out: Content -> Padding -> Border -> Margin.', 'box-sizing: border-box;'],
                    ['Flexbox Axis', 'Flexbox Axes', 'Main axis dikontrol justify-content; cross axis dikontrol align-items.', 'Main axis is controlled by justify-content; cross axis by align-items.', 'display: flex; justify-content: center;'],
                    ['CSS Grid fr Unit', 'CSS Grid fr Unit', 'Unit fraksional yang membagi sisa ruang kosong pada track grid.', 'Fractional unit dividing available free space across grid tracks.', 'grid-template-columns: 1fr 2fr;'],
                    ['Glassmorphism', 'Glassmorphism', 'Gaya UI transparan dengan backdrop-filter: blur() dan border tipis.', 'Translucent UI style combining backdrop-filter: blur() and crisp borders.', 'backdrop-filter: blur(18px);'],
                    ['Event Bubbling', 'Event Bubbling', 'Event DOM merambat naik dari elemen target ke leluhurnya.', 'DOM events propagate upward from target element to ancestors.', 'e.stopPropagation();'],
                    ['Event Delegation', 'Event Delegation', 'Memasang 1 listener pada container untuk menangani banyak elemen anak.', 'Attaching 1 listener to a parent container to handle many child elements.', "list.addEventListener('click', ...)"],
                    ['Closure di JS', 'JS Closure', 'Fungsi yang mengingat variabel dari lexical scope tempat ia dibuat.', 'A function retaining access to variables from its outer lexical scope.', null],
                    ['Promise States', 'Promise States', 'Tiga status Promise: pending, fulfilled, dan rejected.', 'Three Promise states: pending, fulfilled, and rejected.', null],
                    ['Async / Await', 'Async / Await', 'Sintaks modern untuk menulis kode Promise asynchronous secara linear.', 'Syntactic sugar to write asynchronous Promise flows cleanly.', 'const data = await res.json();'],
                    ['localStorage vs sessionStorage', 'localStorage vs sessionStorage', 'localStorage persisten lintas sesi; sessionStorage hilang saat tab ditutup.', 'localStorage persists across sessions; sessionStorage clears on tab close.', null],
                    ['CORS', 'CORS', 'Cross-Origin Resource Sharing: mekanisme header server mengizinkan akses lintas domain.', 'Cross-Origin Resource Sharing: server headers controlling cross-origin access.', null],
                    ['textContent vs innerHTML', 'textContent vs innerHTML', 'textContent aman dari XSS karena tidak mengeksekusi tag HTML.', 'textContent prevents XSS because it never parses HTML markup.', null],
                    ['iframe sandbox', 'iframe sandbox', 'Membatasi skrip, popup, dan akses parent DOM untuk kode tidak tepercaya.', 'Restricts scripts, popups, and parent DOM access for untrusted previews.', '<iframe sandbox="allow-scripts">'],
                    ['WebGL / Three.js', 'WebGL / Three.js', 'Rendering grafis 3D terakselerasi GPU langsung di elemen <canvas>.', 'GPU-accelerated 3D graphics rendered inside a <canvas> element.', null],
                    ['GSAP ScrollTrigger', 'GSAP ScrollTrigger', 'Plugin untuk menyinkronkan timeline animasi dengan posisi scroll pengguna.', 'Plugin syncing animation timelines with user scroll position.', null],
                    ['ARIA Label', 'ARIA Label', 'Atribut aksesibilitas yang memberi nama terbaca bagi tombol ikon.', 'Accessibility attribute providing an accessible name to icon-only controls.', 'aria-label="Play audio"'],
                    ['prefers-reduced-motion', 'prefers-reduced-motion', 'Media query untuk menonaktifkan animasi berat bagi pengguna sensitif.', 'Media query disabling heavy motion for motion-sensitive users.', null],
                    ['Critical Rendering Path', 'Critical Rendering Path', 'Urutan browser mengubah HTML/CSS/JS menjadi piksel di layar.', 'Browser pipeline converting HTML/CSS/JS into pixels on screen.', null],
                    ['Debounce vs Throttle', 'Debounce vs Throttle', 'Debounce menunggu jeda input; Throttle membatasi eksekusi per interval tetap.', 'Debounce waits for pause; Throttle limits execution to fixed intervals.', null],
                ]),
            ],
        ];
    }

    private function databaseCourse(int $catId, int $teacherId): array
    {
        return [
            'category_id' => $catId,
            'teacher_id' => $teacherId,
            'slug' => 'desain-database-dan-sql',
            'title_id' => 'Desain Database Relasional & Optimasi SQL',
            'title_en' => 'Relational Database Design & SQL Optimization',
            'subtitle_id' => 'Dari normalisasi 3NF hingga indexing MySQL dan pencegahan N+1 query.',
            'subtitle_en' => 'From 3NF normalization to MySQL indexing and eliminating N+1 queries.',
            'description_id' => 'Pelajari merancang skema relasional yang bersih, menulis JOIN dan agregasi SQL, memahami transaksi ACID, dan mempercepat query dengan indeks B-Tree.',
            'description_en' => 'Learn clean relational schema design, SQL JOINs and aggregations, ACID transactions, and B-Tree indexing performance.',
            'level' => 'intermediate',
            'thumbnail' => 'database',
            'is_featured' => true,
            'estimated_hours' => 7,
            'rating_avg' => 4.88,
            'students_count' => 76,
            'modules' => [
                [
                    'title_id' => 'Pemodelan Relasional & SQL Query',
                    'title_en' => 'Relational Modeling & SQL Queries',
                    'description_id' => 'Primary key, foreign key, normalisasi, dan JOIN.',
                    'description_en' => 'Primary keys, foreign keys, normalization, and JOINs.',
                    'lessons' => [
                        [
                            'slug' => 'normalisasi-dan-relasi-tabel',
                            'title_id' => 'Normalisasi (1NF - 3NF) & Foreign Key',
                            'title_en' => 'Normalization (1NF - 3NF) & Foreign Keys',
                            'content_id' => "## Menghindari Redundansi Data\n\nNormalisasi memecah tabel besar agar setiap fakta disimpan sekali dan dihubungkan lewat **Foreign Key**.\n\n```sql\nCREATE TABLE enrollments (\n  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,\n  user_id BIGINT UNSIGNED NOT NULL,\n  course_id BIGINT UNSIGNED NOT NULL,\n  UNIQUE KEY uniq_user_course (user_id, course_id)\n);\n```",
                            'content_en' => "## Avoiding Data Redundancy\n\nNormalization splits large tables so each fact is stored once and linked via **Foreign Keys**.\n\n```sql\nCREATE TABLE enrollments (\n  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,\n  user_id BIGINT UNSIGNED NOT NULL,\n  course_id BIGINT UNSIGNED NOT NULL,\n  UNIQUE KEY uniq_user_course (user_id, course_id)\n);\n```",
                        ],
                        [
                            'slug' => 'sql-join-dan-agregasi',
                            'title_id' => 'INNER JOIN, LEFT JOIN & GROUP BY',
                            'title_en' => 'INNER JOIN, LEFT JOIN & GROUP BY',
                            'content_id' => "## Menggabungkan Tabel\n\n```sql\nSELECT c.title_id, COUNT(e.id) AS total_learners\nFROM courses c\nLEFT JOIN enrollments e ON e.course_id = c.id\nGROUP BY c.id\nORDER BY total_learners DESC;\n```",
                            'content_en' => "## Joining Tables\n\n```sql\nSELECT c.title_en, COUNT(e.id) AS total_learners\nFROM courses c\nLEFT JOIN enrollments e ON e.course_id = c.id\nGROUP BY c.id\nORDER BY total_learners DESC;\n```",
                        ],
                    ],
                ],
                [
                    'title_id' => 'Indexing, Transaksi ACID & N+1',
                    'title_en' => 'Indexing, ACID Transactions & N+1',
                    'description_id' => 'Optimasi performa skala produksi pada MySQL.',
                    'description_en' => 'Production-grade MySQL performance tuning.',
                    'lessons' => [
                        [
                            'slug' => 'btree-index-dan-explain',
                            'title_id' => 'Cara Kerja Indeks B-Tree & EXPLAIN',
                            'title_en' => 'How B-Tree Indexes & EXPLAIN Work',
                            'content_id' => "## Mempercepat Pencarian\n\nTanpa indeks, MySQL melakukan *Full Table Scan* `O(n)`. Dengan indeks B-Tree pada kolom `WHERE` / `JOIN`, pencarian turun menjadi `O(log n)`.",
                            'content_en' => "## Speeding Up Lookups\n\nWithout indexes, MySQL performs a Full Table Scan `O(n)`. With B-Tree indexes on `WHERE` / `JOIN` columns, lookups drop to `O(log n)`.",
                        ],
                        [
                            'slug' => 'transaksi-acid-dan-eager-loading',
                            'title_id' => 'Transaksi ACID & Mencegah N+1 Query',
                            'title_en' => 'ACID Transactions & Preventing N+1 Queries',
                            'content_id' => "## Atomisitas & Eager Loading\n\nGunakan `DB::transaction()` saat memindahkan XP atau mengupdate beberapa tabel sekaligus, dan `with()` untuk eager loading relasi.",
                            'content_en' => "## Atomicity & Eager Loading\n\nUse `DB::transaction()` when awarding XP across tables, and `with()` to eager-load relationships.",
                        ],
                    ],
                ],
            ],
            'quizzes' => [
                'standard' => [
                    'title_id' => 'Kuis Database & SQL',
                    'title_en' => 'Database & SQL Quiz',
                    'description_id' => 'Evaluasi pemahaman relasi tabel, SQL JOIN, dan agregasi.',
                    'description_en' => 'Evaluate your understanding of table relations, SQL JOINs, and aggregation.',
                    'questions' => [
                        $this->qMcq('Klausa SQL mana yang digunakan untuk memfilter hasil setelah `GROUP BY`?', 'Which SQL clause filters groups after `GROUP BY`?', [
                            ['id' => 'WHERE', 'en' => 'WHERE', 'correct' => false],
                            ['id' => 'HAVING', 'en' => 'HAVING', 'correct' => true],
                            ['id' => 'ORDER BY', 'en' => 'ORDER BY', 'correct' => false],
                            ['id' => 'LIMIT', 'en' => 'LIMIT', 'correct' => false],
                        ], 'WHERE memfilter baris sebelum agregasi; HAVING memfilter grup setelah agregasi.', 'WHERE filters rows before grouping; HAVING filters aggregated groups.'),
                        $this->qMcq('Jenis JOIN yang menampilkan semua baris dari tabel kiri walau tidak punya pasangan di tabel kanan adalah...', 'Which JOIN keeps all rows from the left table even without a match on the right?', [
                            ['id' => 'INNER JOIN', 'en' => 'INNER JOIN', 'correct' => false],
                            ['id' => 'LEFT JOIN', 'en' => 'LEFT JOIN', 'correct' => true],
                            ['id' => 'CROSS JOIN', 'en' => 'CROSS JOIN', 'correct' => false],
                            ['id' => 'NATURAL JOIN', 'en' => 'NATURAL JOIN', 'correct' => false],
                        ], 'LEFT JOIN mempertahankan seluruh record tabel kiri.', 'LEFT JOIN preserves all left-side records.'),
                        $this->qTf('Primary Key boleh bernilai NULL selama unik.', 'A Primary Key may contain NULL values as long as they are unique.', false, 'Primary Key wajib NOT NULL dan unik.', 'A Primary Key must be both NOT NULL and unique.'),
                        $this->qShort('Perintah SQL untuk melihat rencana eksekusi query di MySQL adalah...', 'The SQL keyword to inspect query execution plans in MySQL is...', 'EXPLAIN', 'EXPLAIN menampilkan apakah query memakai indeks atau full scan.', 'EXPLAIN shows whether indexes or full scans are used.'),
                        $this->qMcq('Dalam ACID, huruf "A" merupakan singkatan dari...', 'In ACID, what does the letter "A" stand for?', [
                            ['id' => 'Atomicity', 'en' => 'Atomicity', 'correct' => true],
                            ['id' => 'Availability', 'en' => 'Availability', 'correct' => false],
                            ['id' => 'Authentication', 'en' => 'Authentication', 'correct' => false],
                            ['id' => 'Aggregation', 'en' => 'Aggregation', 'correct' => false],
                        ], 'Atomicity memastikan seluruh operasi transaksi sukses bersama atau gagal bersama.', 'Atomicity guarantees all-or-nothing execution.'),
                        $this->qTf('Indeks database mempercepat query SELECT tetapi sedikit menambah overhead saat INSERT/UPDATE.', 'Database indexes speed up SELECT queries while adding slight overhead to INSERT/UPDATE.', true, 'Karena struktur B-Tree indeks harus ikut diperbarui saat data berubah.', 'Index B-Trees must be updated whenever rows are inserted or modified.'),
                        $this->qMcq('Bentuk normal yang menghilangkan dependensi transitif antar kolom non-key adalah...', 'Which normal form eliminates transitive dependencies between non-key columns?', [
                            ['id' => '1NF', 'en' => '1NF', 'correct' => false],
                            ['id' => '2NF', 'en' => '2NF', 'correct' => false],
                            ['id' => '3NF', 'en' => '3NF', 'correct' => true],
                            ['id' => '0NF', 'en' => '0NF', 'correct' => false],
                        ], 'Third Normal Form (3NF) memastikan kolom non-key bergantung hanya pada Primary Key.', '3NF ensures non-key attributes depend solely on the key.'),
                        $this->qShort('Fungsi agregasi SQL untuk menghitung jumlah baris adalah...', 'The SQL aggregate function that counts rows is...', 'COUNT', 'COUNT(*) menghitung total baris.', 'COUNT(*) counts total rows.'),
                        $this->qTf('Foreign Key menjamin integritas referensial antar dua tabel.', 'Foreign Keys enforce referential integrity between two tables.', true, 'Mencegah orphan record yang merujuk ke ID yang tidak ada.', 'Prevents orphan references to nonexistent parent IDs.'),
                        $this->qMcq('Masalah N+1 query pada ORM terjadi ketika...', 'The N+1 query problem in an ORM occurs when...', [
                            ['id' => 'Menggunakan terlalu banyak indeks', 'en' => 'Using too many indexes', 'correct' => false],
                            ['id' => 'Mengambil N induk lalu mengeksekusi 1 query tambahan per anak di dalam loop', 'en' => 'Fetching N parents then running 1 extra query per child inside a loop', 'correct' => true],
                            ['id' => 'Menghapus tabel tanpa backup', 'en' => 'Dropping a table without backup', 'correct' => false],
                            ['id' => 'Mengurutkan hasil DESC', 'en' => 'Sorting results DESC', 'correct' => false],
                        ], 'Solusinya adalah Eager Loading (`with()`).', 'Solved using Eager Loading (`with()`).'),
                    ],
                ],
                'alter_ego' => [
                    'title_id' => 'Tantangan Alter Ego: Tuning & Concurrency MySQL',
                    'title_en' => 'Alter Ego Challenge: MySQL Tuning & Concurrency',
                    'description_id' => 'Uji penguasaan composite index, deadlock, dan query tuning.',
                    'description_en' => 'Test your mastery of composite indexes, deadlocks, and query tuning.',
                    'questions' => [
                        $this->qMcq('Pada composite index `(category_id, status, created_at)`, query mana yang PALING efektif memanfaatkan indeks?', 'For composite index `(category_id, status, created_at)`, which query uses the leftmost prefix best?', [
                            ['id' => 'WHERE created_at > NOW()', 'en' => 'WHERE created_at > NOW()', 'correct' => false],
                            ['id' => 'WHERE category_id = 2 AND status = "published"', 'en' => 'WHERE category_id = 2 AND status = "published"', 'correct' => true],
                            ['id' => 'WHERE status = "published"', 'en' => 'WHERE status = "published"', 'correct' => false],
                            ['id' => 'ORDER BY created_at', 'en' => 'ORDER BY created_at', 'correct' => false],
                        ], 'Aturan leftmost prefix mengharuskan kolom paling kiri ikut dipakai.', 'The leftmost prefix rule requires leading columns in the filter.'),
                        $this->qTf('Charset `utf8mb4` di MySQL mendukung karakter emoji dan Unicode 4-byte penuh.', 'MySQL `utf8mb4` supports full 4-byte Unicode including emojis.', true, 'Charset `utf8` lama di MySQL hanya 3-byte.', 'Legacy MySQL `utf8` only supports 3 bytes.'),
                        $this->qShort('Pencegahan utama SQL Injection adalah menggunakan Prepared ...', 'The primary defense against SQL Injection is using Prepared ...', 'Statements', 'Prepared Statements memisahkan kode SQL dari parameter data.', 'Prepared Statements separate SQL syntax from user parameters.'),
                        $this->qMcq('Covering Index berarti...', 'A Covering Index means...', [
                            ['id' => 'Indeks mencakup semua kolom yang dibutuhkan query sehingga tidak perlu membaca baris tabel', 'en' => 'The index contains all queried columns so table rows need not be read', 'correct' => true],
                            ['id' => 'Semua tabel hanya punya 1 indeks', 'en' => 'Every table has only 1 index', 'correct' => false],
                            ['id' => 'Indeks mengenkripsi isi tabel', 'en' => 'The index encrypts table rows', 'correct' => false],
                            ['id' => 'Indeks otomatis menghapus duplikat', 'en' => 'The index auto-deletes duplicates', 'correct' => false],
                        ], 'Ditandai "Using index" di EXPLAIN.', 'Shown as "Using index" in EXPLAIN.'),
                        $this->qTf('Deadlock terjadi ketika dua transaksi saling menunggu kunci (lock) yang dipegang satu sama lain.', 'A deadlock occurs when two transactions mutually wait on locks held by each other.', true, 'Mengunci baris dalam urutan konsisten membantu mencegah deadlock.', 'Acquiring locks in a consistent order helps prevent deadlocks.'),
                        $this->qMcq('Klausa `SELECT ... FOR UPDATE` digunakan untuk...', '`SELECT ... FOR UPDATE` is used to...', [
                            ['id' => 'Mengunci baris yang dibaca selama transaksi agar aman dari race condition', 'en' => 'Pessimistically lock selected rows during a transaction against race conditions', 'correct' => true],
                            ['id' => 'Menghapus tabel sementara', 'en' => 'Drop temporary tables', 'correct' => false],
                            ['id' => 'Mengubah skema tabel', 'en' => 'Alter table schema', 'correct' => false],
                            ['id' => 'Membaca cache Redis', 'en' => 'Read Redis cache', 'correct' => false],
                        ], 'Pessimistic locking menjaga konsistensi saldo/poin.', 'Pessimistic locking prevents concurrent update anomalies.'),
                        $this->qShort('Nama storage engine default di MySQL modern yang mendukung transaksi dan foreign key adalah...', 'The default MySQL storage engine supporting ACID transactions and foreign keys is...', 'InnoDB', 'InnoDB adalah engine standar MySQL.', 'InnoDB is MySQL\'s standard engine.'),
                        $this->qTf('Menggunakan `LIKE "%kata%"` dengan wildcard di awal dapat memanfaatkan indeks B-Tree standar secara optimal.', 'Using `LIKE "%word%"` with a leading wildcard efficiently uses a standard B-Tree index.', false, 'Wildcard di awal memaksa scan penuh; gunakan Full-Text Index.', 'Leading wildcards prevent B-Tree range scans; use Full-Text indexes.'),
                        $this->qMcq('Pada Laravel, method apa yang memuat relasi anak tanpa mengeksekusi query di dalam loop?', 'In Laravel, which method eager-loads child relations outside the loop?', [
                            ['id' => 'with()', 'en' => 'with()', 'correct' => true],
                            ['id' => 'sleep()', 'en' => 'sleep()', 'correct' => false],
                            ['id' => 'chunk()', 'en' => 'chunk()', 'correct' => false],
                            ['id' => 'tap()', 'en' => 'tap()', 'correct' => false],
                        ], '`Model::with("relation")` mencegah N+1 query.', '`Model::with("relation")` prevents N+1 queries.'),
                        $this->qTf('UUID acak (v4) selalu lebih cepat diindeks sebagai clustered primary key InnoDB dibanding integer auto-increment.', 'Random UUIDv4 is always faster as an InnoDB clustered primary key than auto-increment integers.', false, 'UUID acak menyebabkan page fragmentation pada B-Tree clustered index.', 'Random UUIDs cause B-Tree page splits and fragmentation.'),
                    ],
                ],
            ],
            'deck' => [
                'title_id' => 'Kartu Kilat Database & MySQL',
                'title_en' => 'Database & MySQL Flashcards',
                'description_id' => '20 konsep kunci desain database relasional dan SQL.',
                'description_en' => '20 key concepts of relational database design and SQL.',
                'cards' => $this->buildGenericCards([
                    ['Primary Key', 'Primary Key', 'Pengidentifikasi unik setiap baris pada tabel, tidak boleh NULL.', 'Unique row identifier in a table, never NULL.', null],
                    ['Foreign Key', 'Foreign Key', 'Kolom yang merujuk ke Primary Key tabel lain untuk menjaga integritas.', 'Column referencing another table\'s Primary Key for integrity.', null],
                    ['1NF (First Normal Form)', '1NF (First Normal Form)', 'Setiap kolom hanya berisi nilai atomik, tanpa grup berulang.', 'Each column holds atomic values with no repeating groups.', null],
                    ['3NF (Third Normal Form)', '3NF (Third Normal Form)', 'Menghilangkan ketergantungan transitif antar kolom non-key.', 'Eliminates transitive dependencies among non-key attributes.', null],
                    ['INNER JOIN', 'INNER JOIN', 'Mengembalikan baris yang memiliki kecocokan di kedua tabel.', 'Returns only rows matching in both joined tables.', null],
                    ['LEFT JOIN', 'LEFT JOIN', 'Mengembalikan semua baris tabel kiri beserta pasangan kanan jika ada.', 'Returns all left table rows plus matching right rows if any.', null],
                    ['GROUP BY + HAVING', 'GROUP BY + HAVING', 'GROUP BY mengelompokkan baris; HAVING memfilter hasil grup.', 'GROUP BY aggregates rows; HAVING filters the aggregated groups.', null],
                    ['B-Tree Index', 'B-Tree Index', 'Struktur indeks seimbang yang mempercepat pencarian menjadi O(log n).', 'Balanced tree index accelerating lookups to O(log n).', null],
                    ['Leftmost Prefix Rule', 'Leftmost Prefix Rule', 'Composite index bekerja optimal jika kolom awal di indeks ikut difilter.', 'Composite indexes require leading columns to be used in filters.', null],
                    ['ACID', 'ACID', 'Atomicity, Consistency, Isolation, Durability pada transaksi database.', 'Atomicity, Consistency, Isolation, Durability in DB transactions.', null],
                    ['InnoDB Engine', 'InnoDB Engine', 'Storage engine MySQL dengan dukungan transaksi, row-level lock, dan FK.', 'MySQL engine supporting transactions, row-level locking, and FKs.', null],
                    ['N+1 Query Problem', 'N+1 Query Problem', 'Anti-pattern ketika relasi dimuat satu per satu di dalam loop.', 'Anti-pattern caused by lazy loading relations inside a loop.', "Course::with('category')->get();"],
                    ['Prepared Statement', 'Prepared Statement', 'Mengirim template SQL dan parameter secara terpisah untuk mencegah SQLi.', 'Sends SQL template and bound parameters separately to prevent SQLi.', null],
                    ['EXPLAIN', 'EXPLAIN', 'Perintah analisis rencana eksekusi query dan penggunaan indeks.', 'Command inspecting query execution plans and index usage.', 'EXPLAIN SELECT * FROM users;'],
                    ['Deadlock', 'Deadlock', 'Dua transaksi saling menunggu lock sehingga salah satunya harus di-rollback.', 'Two transactions mutually blocked on locks until one is rolled back.', null],
                    ['Unique Constraint', 'Unique Constraint', 'Menjamin tidak ada nilai duplikat pada satu atau kombinasi kolom.', 'Guarantees no duplicate values in a column or column tuple.', null],
                    ['Cascade Delete', 'Cascade Delete', 'Menghapus otomatis baris anak saat baris induk dihapus.', 'Automatically deletes child rows when the parent row is deleted.', null],
                    ['utf8mb4', 'utf8mb4', 'Encoding Unicode 4-byte penuh di MySQL (termasuk emoji).', 'Full 4-byte Unicode encoding in MySQL (including emojis).', null],
                    ['Pagination Offset vs Cursor', 'Offset vs Cursor Pagination', 'Cursor pagination tetap cepat pada jutaan baris dibanding OFFSET besar.', 'Cursor pagination stays fast on large datasets unlike deep OFFSETs.', null],
                    ['Database Migration', 'Database Migration', 'Skrip version-control untuk evolusi skema database secara terstruktur.', 'Version-controlled scripts evolving database schemas reliably.', 'php artisan migrate'],
                ]),
            ],
        ];
    }

    private function networkCourse(int $catId, int $teacherId): array
    {
        return [
            'category_id' => $catId,
            'teacher_id' => $teacherId,
            'slug' => 'jaringan-tcp-ip-dns',
            'title_id' => 'Jaringan Komputer, TCP/IP, DNS & HTTP',
            'title_en' => 'Computer Networks, TCP/IP, DNS & HTTP',
            'subtitle_id' => 'Pahami perjalanan paket data dari browser Anda hingga server global.',
            'subtitle_en' => 'Understand the packet journey from your browser to global servers.',
            'description_id' => 'Pelajari model OSI 7 lapis, alamat IPv4/IPv6, subnetting CIDR, resolusi DNS, TLS handshake, dan cara membaca status HTTP.',
            'description_en' => 'Learn the 7-layer OSI model, IPv4/IPv6 addressing, CIDR subnetting, DNS resolution, TLS handshakes, and HTTP diagnostics.',
            'level' => 'beginner',
            'thumbnail' => 'network',
            'is_featured' => false,
            'estimated_hours' => 5,
            'rating_avg' => 4.84,
            'students_count' => 61,
            'modules' => [
                [
                    'title_id' => 'Model OSI, IP & Subnetting',
                    'title_en' => 'OSI Model, IP & Subnetting',
                    'description_id' => 'Lapisan jaringan dan pengalamatan IP.',
                    'description_en' => 'Network layers and IP addressing.',
                    'lessons' => [
                        [
                            'slug' => 'osi-7-layer-dan-tcp-ip',
                            'title_id' => 'Model OSI 7 Lapis & Paket TCP/IP',
                            'title_en' => '7-Layer OSI Model & TCP/IP Packets',
                            'content_id' => "## Dari Fisik ke Aplikasi\n\n1. Physical\n2. Data Link (MAC)\n3. Network (IP)\n4. Transport (TCP/UDP)\n5. Session\n6. Presentation (TLS)\n7. Application (HTTP/DNS)",
                            'content_en' => "## From Physical to Application\n\n1. Physical\n2. Data Link (MAC)\n3. Network (IP)\n4. Transport (TCP/UDP)\n5. Session\n6. Presentation (TLS)\n7. Application (HTTP/DNS)",
                        ],
                        [
                            'slug' => 'ipv4-cidr-dan-port',
                            'title_id' => 'IPv4, CIDR Subnetting & Port Umum',
                            'title_en' => 'IPv4, CIDR Subnetting & Common Ports',
                            'content_id' => "## Port Penting\n\n- `22`: SSH\n- `53`: DNS\n- `80`: HTTP\n- `443`: HTTPS\n- `3306`: MySQL",
                            'content_en' => "## Essential Ports\n\n- `22`: SSH\n- `53`: DNS\n- `80`: HTTP\n- `443`: HTTPS\n- `3306`: MySQL",
                        ],
                    ],
                ],
                [
                    'title_id' => 'DNS, TCP Handshake & HTTPS',
                    'title_en' => 'DNS, TCP Handshake & HTTPS',
                    'description_id' => 'Bagaimana domain berubah menjadi koneksi terenkripsi.',
                    'description_en' => 'How domains become encrypted connections.',
                    'lessons' => [
                        [
                            'slug' => 'resolusi-dns-dan-record',
                            'title_id' => 'Cara Kerja DNS & Tipe Record',
                            'title_en' => 'How DNS Works & Record Types',
                            'content_id' => "## Buku Telepon Internet\n\n`A` memetakan domain ke IPv4, `AAAA` ke IPv6, `CNAME` membuat alias, dan `MX` mengarahkan email.",
                            'content_en' => "## The Internet Phonebook\n\n`A` maps domains to IPv4, `AAAA` to IPv6, `CNAME` aliases domains, and `MX` routes email.",
                        ],
                        [
                            'slug' => 'tcp-handshake-dan-tls',
                            'title_id' => 'TCP 3-Way Handshake & Enkripsi TLS',
                            'title_en' => 'TCP 3-Way Handshake & TLS Encryption',
                            'content_id' => "## SYN -> SYN-ACK -> ACK\n\nTCP memastikan keandalan paket sebelum TLS menegosiasikan kunci enkripsi simetris untuk HTTPS.",
                            'content_en' => "## SYN -> SYN-ACK -> ACK\n\nTCP guarantees reliable packet delivery before TLS negotiates symmetric session keys for HTTPS.",
                        ],
                    ],
                ],
            ],
            'quizzes' => [
                'standard' => [
                    'title_id' => 'Kuis Jaringan Komputer',
                    'title_en' => 'Computer Networks Quiz',
                    'description_id' => 'Uji pengetahuan tentang OSI, port, DNS, dan TCP/UDP.',
                    'description_en' => 'Test your knowledge of OSI, ports, DNS, and TCP/UDP.',
                    'questions' => [
                        $this->qShort('Port standar untuk protokol HTTPS adalah...', 'The standard port for HTTPS is...', '443', 'HTTPS berjalan pada TCP port 443.', 'HTTPS runs on TCP port 443.'),
                        $this->qMcq('Lapisan OSI tempat router dan alamat IP beroperasi adalah...', 'Which OSI layer handles routers and IP addresses?', [
                            ['id' => 'Layer 2 (Data Link)', 'en' => 'Layer 2 (Data Link)', 'correct' => false],
                            ['id' => 'Layer 3 (Network)', 'en' => 'Layer 3 (Network)', 'correct' => true],
                            ['id' => 'Layer 4 (Transport)', 'en' => 'Layer 4 (Transport)', 'correct' => false],
                            ['id' => 'Layer 7 (Application)', 'en' => 'Layer 7 (Application)', 'correct' => false],
                        ], 'IP berada di Layer 3 (Network).', 'IP operates at Layer 3 (Network).'),
                        $this->qTf('UDP menjamin semua paket tiba berurutan tanpa hilang.', 'UDP guarantees all packets arrive in order without loss.', false, 'TCP yang menjamin keandalan; UDP lebih cepat tanpa koneksi.', 'TCP guarantees reliability; UDP is connectionless and fast.'),
                        $this->qMcq('Record DNS yang memetakan nama domain langsung ke alamat IPv4 adalah...', 'Which DNS record maps a domain directly to an IPv4 address?', [
                            ['id' => 'MX', 'en' => 'MX', 'correct' => false],
                            ['id' => 'A', 'en' => 'A', 'correct' => true],
                            ['id' => 'TXT', 'en' => 'TXT', 'correct' => false],
                            ['id' => 'PTR', 'en' => 'PTR', 'correct' => false],
                        ], 'Record A untuk IPv4, AAAA untuk IPv6.', 'A records map IPv4; AAAA maps IPv6.'),
                        $this->qShort('Urutan 3-way handshake TCP adalah SYN, SYN-ACK, dan ...', 'The TCP 3-way handshake sequence is SYN, SYN-ACK, and ...', 'ACK', 'Klien menutup handshake dengan ACK.', 'The client completes the handshake with ACK.'),
                        $this->qMcq('Port default untuk server MySQL adalah...', 'The default port for MySQL server is...', [
                            ['id' => '5432', 'en' => '5432', 'correct' => false],
                            ['id' => '3306', 'en' => '3306', 'correct' => true],
                            ['id' => '6379', 'en' => '6379', 'correct' => false],
                            ['id' => '8080', 'en' => '8080', 'correct' => false],
                        ], 'MySQL menggunakan port 3306.', 'MySQL listens on port 3306.'),
                        $this->qTf('Alamat `127.0.0.1` disebut alamat loopback (localhost).', '`127.0.0.1` is known as the loopback address (localhost).', true, 'Lalu lintas ke 127.0.0.1 tetap di dalam mesin yang sama.', 'Traffic to 127.0.0.1 stays on the local host.'),
                        $this->qMcq('Protokol yang otomatis membagikan alamat IP ke perangkat di jaringan lokal adalah...', 'Which protocol automatically assigns IP addresses on a local network?', [
                            ['id' => 'DHCP', 'en' => 'DHCP', 'correct' => true],
                            ['id' => 'ARP', 'en' => 'ARP', 'correct' => false],
                            ['id' => 'SMTP', 'en' => 'SMTP', 'correct' => false],
                            ['id' => 'ICMP', 'en' => 'ICMP', 'correct' => false],
                        ], 'DHCP (Dynamic Host Configuration Protocol).', 'DHCP dynamically leases IP configurations.'),
                        $this->qTf('HTTP/2 dan HTTP/3 mendukung multiplexing permintaan dalam satu koneksi.', 'HTTP/2 and HTTP/3 support multiplexing requests over a single connection.', true, 'Multiplexing mengurangi latensi head-of-line.', 'Multiplexing cuts connection overhead.'),
                        $this->qMcq('Perintah `ping` mengirim paket protokol...', 'The `ping` utility sends packets using which protocol?', [
                            ['id' => 'ICMP', 'en' => 'ICMP', 'correct' => true],
                            ['id' => 'FTP', 'en' => 'FTP', 'correct' => false],
                            ['id' => 'SSH', 'en' => 'SSH', 'correct' => false],
                            ['id' => 'SNMP', 'en' => 'SNMP', 'correct' => false],
                        ], 'ping memakai ICMP Echo Request & Reply.', 'ping uses ICMP Echo Request & Reply.'),
                    ],
                ],
                'alter_ego' => [
                    'title_id' => 'Tantangan Alter Ego: Subnetting & Protokol',
                    'title_en' => 'Alter Ego Challenge: Subnetting & Protocols',
                    'description_id' => 'Uji ketepatan CIDR, DNS TTL, dan arsitektur TLS.',
                    'description_en' => 'Test your precision on CIDR, DNS TTL, and TLS architecture.',
                    'questions' => [
                        $this->qMcq('Subnet IPv4 `/24` memiliki berapa alamat host yang dapat digunakan?', 'How many usable host addresses exist in an IPv4 `/24` subnet?', [
                            ['id' => '256', 'en' => '256', 'correct' => false],
                            ['id' => '254', 'en' => '254', 'correct' => true],
                            ['id' => '255', 'en' => '255', 'correct' => false],
                            ['id' => '128', 'en' => '128', 'correct' => false],
                        ], '256 dikurangi network address dan broadcast address = 254.', '256 minus network and broadcast addresses = 254.'),
                        $this->qShort('Protokol yang menerjemahkan IP menjadi alamat MAC di LAN adalah...', 'The protocol resolving IP addresses to MAC addresses on a LAN is...', 'ARP', 'Address Resolution Protocol (ARP).', 'Address Resolution Protocol (ARP).'),
                        $this->qTf('Rentang IP `192.168.0.0/16` termasuk alamat IP privat (RFC 1918).', 'The `192.168.0.0/16` range is a private IP range (RFC 1918).', true, 'Tidak dirutekan langsung di internet publik tanpa NAT.', 'Not routable on public internet without NAT.'),
                        $this->qMcq('HTTP/3 berjalan di atas protokol transport...', 'HTTP/3 runs on top of which transport protocol?', [
                            ['id' => 'QUIC (berbasis UDP)', 'en' => 'QUIC (over UDP)', 'correct' => true],
                            ['id' => 'TCP murni', 'en' => 'Raw TCP', 'correct' => false],
                            ['id' => 'ICMP', 'en' => 'ICMP', 'correct' => false],
                            ['id' => 'SCTP', 'en' => 'SCTP', 'correct' => false],
                        ], 'QUIC menghilangkan TCP head-of-line blocking.', 'QUIC eliminates TCP head-of-line blocking.'),
                        $this->qShort('Mekanisme menerjemahkan IP privat jaringan lokal ke IP publik disebut...', 'Translating private LAN IPs to a public IP is abbreviated...', 'NAT', 'Network Address Translation (NAT).', 'Network Address Translation (NAT).'),
                        $this->qTf('Anycast memungkinkan banyak server di lokasi berbeda memakai satu alamat IP yang sama.', 'Anycast allows multiple servers in different regions to share a single IP address.', true, 'BGP merutekan paket ke node terdekat.', 'BGP routes traffic to the topologically nearest node.'),
                        $this->qMcq('Header HTTP `Cache-Control: max-age=3600` berarti respons di-cache selama...', 'HTTP header `Cache-Control: max-age=3600` caches the response for...', [
                            ['id' => '1 menit', 'en' => '1 minute', 'correct' => false],
                            ['id' => '1 jam (3600 detik)', 'en' => '1 hour (3600 seconds)', 'correct' => true],
                            ['id' => '36 jam', 'en' => '36 hours', 'correct' => false],
                            ['id' => '1 hari', 'en' => '1 day', 'correct' => false],
                        ], 'max-age dinyatakan dalam detik.', 'max-age is specified in seconds.'),
                        $this->qTf('TLS 1.3 membutuhkan lebih banyak round-trip handshake dibanding TLS 1.2.', 'TLS 1.3 requires more handshake round-trips than TLS 1.2.', false, 'TLS 1.3 memangkas handshake menjadi 1-RTT (atau 0-RTT).', 'TLS 1.3 cuts handshakes down to 1-RTT (or 0-RTT).'),
                        $this->qMcq('Status HTTP `301 Moved Permanently` memberi tahu browser dan search engine bahwa...', 'HTTP `301 Moved Permanently` informs browsers and search engines that...', [
                            ['id' => 'URL telah berpindah secara permanen ke lokasi baru', 'en' => 'The URL has permanently moved to a new location', 'correct' => true],
                            ['id' => 'Server kelebihan beban', 'en' => 'The server is overloaded', 'correct' => false],
                            ['id' => 'Kredensial ditolak', 'en' => 'Credentials were rejected', 'correct' => false],
                            ['id' => 'Koneksi diputus', 'en' => 'Connection dropped', 'correct' => false],
                        ], '301 digunakan untuk redirect permanen.', '301 indicates permanent URL redirection.'),
                        $this->qShort('Panjang alamat IPv6 adalah ... bit.', 'An IPv6 address is ... bits long.', '128', 'IPv4 32-bit, sedangkan IPv6 128-bit.', 'IPv4 is 32-bit; IPv6 is 128-bit.'),
                    ],
                ],
            ],
            'deck' => [
                'title_id' => 'Kartu Kilat Jaringan Komputer',
                'title_en' => 'Computer Networks Flashcards',
                'description_id' => '20 istilah krusial jaringan, protokol, dan infrastruktur web.',
                'description_en' => '20 crucial networking, protocol, and web infrastructure terms.',
                'cards' => $this->buildGenericCards([
                    ['OSI 7 Layers', 'OSI 7 Layers', 'Physical, Data Link, Network, Transport, Session, Presentation, Application.', 'Physical, Data Link, Network, Transport, Session, Presentation, Application.', null],
                    ['TCP vs UDP', 'TCP vs UDP', 'TCP handal dengan ACK & urutan; UDP cepat tanpa koneksi (streaming/DNS).', 'TCP is reliable with ACKs; UDP is connectionless and low-latency.', null],
                    ['3-Way Handshake', '3-Way Handshake', 'SYN -> SYN-ACK -> ACK untuk membuka sesi TCP.', 'SYN -> SYN-ACK -> ACK to establish a TCP session.', null],
                    ['DNS A Record', 'DNS A Record', 'Memetakan hostname ke alamat IPv4 32-bit.', 'Maps a hostname to a 32-bit IPv4 address.', null],
                    ['DNS CNAME', 'DNS CNAME', 'Canonical Name: membuat alias satu domain ke domain lain.', 'Canonical Name: aliases one domain name to another.', null],
                    ['CIDR /24', 'CIDR /24', 'Subnet mask 255.255.255.0 dengan 254 host yang dapat dipakai.', 'Subnet mask 255.255.255.0 providing 254 usable hosts.', null],
                    ['NAT', 'NAT', 'Network Address Translation: menerjemahkan IP privat ke IP publik.', 'Network Address Translation: maps private IPs to a public IP.', null],
                    ['DHCP', 'DHCP', 'Mengalokasikan IP, subnet mask, gateway, dan DNS secara otomatis.', 'Automatically leases IP, subnet mask, gateway, and DNS.', null],
                    ['ARP', 'ARP', 'Mencari alamat MAC dari alamat IP di segmen LAN.', 'Resolves a MAC address from an IP address on a LAN.', null],
                    ['Port 443', 'Port 443', 'Port standar untuk lalu lintas HTTPS terenkripsi TLS.', 'Standard port for TLS-encrypted HTTPS traffic.', null],
                    ['Port 22', 'Port 22', 'Port standar untuk akses remote aman SSH.', 'Standard port for secure remote shell SSH.', null],
                    ['TLS 1.3', 'TLS 1.3', 'Versi TLS modern dengan handshake 1-RTT dan cipher yang lebih aman.', 'Modern TLS version with 1-RTT handshake and stronger ciphers.', null],
                    ['HTTP 200 vs 201', 'HTTP 200 vs 201', '200 OK sukses umum; 201 Created berarti resource baru berhasil dibuat.', '200 OK is general success; 201 Created confirms new resource creation.', null],
                    ['HTTP 401 vs 403', 'HTTP 401 vs 403', '401 belum terautentikasi; 403 terautentikasi tapi tidak punya izin.', '401 unauthenticated; 403 authenticated but forbidden.', null],
                    ['HTTP 429', 'HTTP 429', 'Too Many Requests: permintaan dibatasi oleh rate limiter.', 'Too Many Requests: blocked by rate limiting.', null],
                    ['CDN', 'CDN', 'Content Delivery Network: menyebarkan aset di edge node dekat pengguna.', 'Content Delivery Network: caches assets at edge nodes near users.', null],
                    ['Reverse Proxy', 'Reverse Proxy', 'Server perantara (Nginx/Cloudflare) yang meneruskan request ke backend.', 'Intermediary server forwarding client requests to backend origins.', null],
                    ['Latency vs Bandwidth', 'Latency vs Bandwidth', 'Latency adalah waktu tempuh paket; Bandwidth adalah kapasitas jalur data.', 'Latency is travel delay; Bandwidth is maximum data throughput.', null],
                    ['ICMP / Ping', 'ICMP / Ping', 'Mengukur jangkauan host dan waktu pulang-pergi (RTT).', 'Measures host reachability and round-trip time (RTT).', null],
                    ['WebSocket', 'WebSocket', 'Saluran komunikasi dua arah penuh (full-duplex) persisten di atas TCP.', 'Persistent full-duplex bidirectional channel over TCP.', null],
                ]),
            ],
        ];
    }

    private function securityCourse(int $catId, int $teacherId): array
    {
        return [
            'category_id' => $catId,
            'teacher_id' => $teacherId,
            'slug' => 'keamanan-siber-aplikasi-web',
            'title_id' => 'Keamanan Siber & Pertahanan Aplikasi Web',
            'title_en' => 'Cybersecurity & Web Application Defense',
            'subtitle_id' => 'Lindungi aplikasi dari XSS, CSRF, SQL Injection, dan kebocoran kredensial.',
            'subtitle_en' => 'Defend applications against XSS, CSRF, SQL Injection, and credential leaks.',
            'description_id' => 'Pelajari ancaman OWASP Top 10, cara kerja hashing password modern (bcrypt/Argon2), proteksi CSRF token, sanitasi input, dan manajemen rahasia produksi.',
            'description_en' => 'Study the OWASP Top 10, modern password hashing (bcrypt/Argon2), CSRF tokens, input sanitization, and production secrets hygiene.',
            'level' => 'intermediate',
            'thumbnail' => 'shield',
            'is_featured' => false,
            'estimated_hours' => 6,
            'rating_avg' => 4.91,
            'students_count' => 93,
            'modules' => [
                [
                    'title_id' => 'OWASP Top 10 & Injeksi',
                    'title_en' => 'OWASP Top 10 & Injection Defense',
                    'description_id' => 'Mencegah SQL Injection dan Cross-Site Scripting (XSS).',
                    'description_en' => 'Preventing SQL Injection and Cross-Site Scripting (XSS).',
                    'lessons' => [
                        [
                            'slug' => 'mitigasi-xss-dan-sanitasi',
                            'title_id' => 'Cross-Site Scripting (XSS) & Output Escaping',
                            'title_en' => 'Cross-Site Scripting (XSS) & Output Escaping',
                            'content_id' => "## Jangan Pernah Percaya Input Pengguna\n\nDi Laravel Blade, `{{ \$userInput }}` otomatis melakukan HTML escaping untuk mencegah skrip `<script>` dieksekusi di browser korban.\n\nJika menerima Markdown, strip raw HTML dan blokir URL `javascript:`.",
                            'content_en' => "## Never Trust User Input\n\nIn Laravel Blade, `{{ \$userInput }}` automatically escapes HTML to prevent `<script>` execution in victims' browsers.\n\nWhen accepting Markdown, strip raw HTML and disallow `javascript:` links.",
                        ],
                        [
                            'slug' => 'csrf-dan-otorisasi-policy',
                            'title_id' => 'CSRF Token & Otorisasi Berbasis Policy',
                            'title_en' => 'CSRF Tokens & Policy-Based Authorization',
                            'content_id' => "## Broken Access Control\n\nMemeriksa login saja tidak cukup. Selalu verifikasi apakah pengguna berhak mengakses resource tertentu (IDOR prevention) lewat Policy!",
                            'content_en' => "## Broken Access Control\n\nChecking authentication alone is never enough. Always verify resource ownership via Policies to stop IDOR!",
                        ],
                    ],
                ],
                [
                    'title_id' => 'Kriptografi & Keamanan Produksi',
                    'title_en' => 'Cryptography & Production Security',
                    'description_id' => 'Hashing, TLS, rate limiting, dan manajemen secret.',
                    'description_en' => 'Hashing, TLS, rate limiting, and secret management.',
                    'lessons' => [
                        [
                            'slug' => 'hashing-vs-enkripsi',
                            'title_id' => 'Password Hashing (Bcrypt/Argon2) vs Enkripsi',
                            'title_en' => 'Password Hashing (Bcrypt/Argon2) vs Encryption',
                            'content_id' => "## Satu Arah vs Dua Arah\n\nPassword wajib **di-hash** dengan salt acak dan cost factor tinggi (bukan dienkripsi AES atau MD5) agar tidak bisa dikembalikan ke plaintext.",
                            'content_en' => "## One-Way vs Two-Way\n\nPasswords must be **hashed** with per-user salts and high work factors (never AES-encrypted or MD5) so plaintext cannot be recovered.",
                        ],
                        [
                            'slug' => 'rate-limiting-dan-secrets',
                            'title_id' => 'Rate Limiting & Manajemen Secret Edge',
                            'title_en' => 'Rate Limiting & Edge Secret Management',
                            'content_id' => "## Perlindungan Brute Force\n\nTerapkan rate limiter pada endpoint login dan forum, serta simpan `APP_KEY` dan kredensial DB di secrets platform, bukan di Git.",
                            'content_en' => "## Brute-Force Defense\n\nApply rate limiters to login and forum endpoints, and store `APP_KEY` and DB credentials in platform secrets, never in Git.",
                        ],
                    ],
                ],
            ],
            'quizzes' => [
                'standard' => [
                    'title_id' => 'Kuis Keamanan Siber',
                    'title_en' => 'Cybersecurity Quiz',
                    'description_id' => 'Uji pemahaman XSS, CSRF, hashing, dan kontrol akses.',
                    'description_en' => 'Test your knowledge of XSS, CSRF, hashing, and access control.',
                    'questions' => [
                        $this->qMcq('Sintaks Blade mana yang aman dari XSS karena otomatis meng-escape HTML?', 'Which Blade syntax prevents XSS by auto-escaping HTML?', [
                            ['id' => '{!! $text !!}', 'en' => '{!! $text !!}', 'correct' => false],
                            ['id' => '{{ $text }}', 'en' => '{{ $text }}', 'correct' => true],
                            ['id' => '@php echo $text; @endphp', 'en' => '@php echo $text; @endphp', 'correct' => false],
                            ['id' => '<?php echo $text; ?>', 'en' => '<?php echo $text; ?>', 'correct' => false],
                        ], '{{ }} menjalankan htmlspecialchars secara otomatis.', '{{ }} automatically escapes output via htmlspecialchars.'),
                        $this->qShort('Celah di mana pengguna dapat mengakses data milik pengguna lain hanya dengan mengganti ID di URL disebut...', 'A flaw where users access another user\'s data by changing a URL ID is abbreviated...', 'IDOR', 'Insecure Direct Object Reference (IDOR).', 'Insecure Direct Object Reference (IDOR).'),
                        $this->qTf('MD5 dan SHA1 aman digunakan untuk menyimpan password pengguna saat ini.', 'MD5 and SHA1 are safe for storing user passwords today.', false, 'Keduanya terlalu cepat dan rentan brute-force; gunakan bcrypt atau Argon2id.', 'Both are too fast and vulnerable; use bcrypt or Argon2id.'),
                        $this->qMcq('Direktif `@csrf` di form Laravel berfungsi untuk mencegah serangan...', 'Laravel\'s `@csrf` directive defends against...', [
                            ['id' => 'DDoS', 'en' => 'DDoS', 'correct' => false],
                            ['id' => 'Cross-Site Request Forgery', 'en' => 'Cross-Site Request Forgery', 'correct' => true],
                            ['id' => 'Man-in-the-Middle', 'en' => 'Man-in-the-Middle', 'correct' => false],
                            ['id' => 'Buffer Overflow', 'en' => 'Buffer Overflow', 'correct' => false],
                        ], 'Token CSRF memverifikasi request berasal dari sesi aplikasi resmi.', 'CSRF tokens verify requests originate from the authenticated app session.'),
                        $this->qTf('Enkripsi bersifat dua arah (bisa didekripsi dengan kunci), sedangkan hashing bersifat satu arah.', 'Encryption is two-way (reversible with a key), whereas hashing is one-way.', true, 'Hashing tidak dirancang untuk dikembalikan ke nilai asli.', 'Hashes are not designed to be reversed.'),
                        $this->qMcq('Flag cookie yang mencegah JavaScript (`document.cookie`) membaca session cookie adalah...', 'Which cookie flag prevents JavaScript (`document.cookie`) from reading a session cookie?', [
                            ['id' => 'HttpOnly', 'en' => 'HttpOnly', 'correct' => true],
                            ['id' => 'Path', 'en' => 'Path', 'correct' => false],
                            ['id' => 'Max-Age', 'en' => 'Max-Age', 'correct' => false],
                            ['id' => 'Domain', 'en' => 'Domain', 'correct' => false],
                        ], 'HttpOnly melindungi token sesi dari pencurian via XSS.', 'HttpOnly protects session cookies from XSS theft.'),
                        $this->qShort('Prinsip keamanan bahwa pengguna hanya diberi hak akses seminimal yang dibutuhkan disebut Principle of Least ...', 'Granting users only the minimal permissions needed is the Principle of Least ...', 'Privilege', 'Principle of Least Privilege.', 'Principle of Least Privilege.'),
                        $this->qTf('Mengaktifkan `APP_DEBUG=true` di server produksi aman karena membantu pengguna melihat error.', 'Leaving `APP_DEBUG=true` in production is safe because it helps users read errors.', false, 'Stack trace membocorkan path server, query, dan konfigurasi.', 'Debug traces leak internal paths, queries, and config.'),
                        $this->qMcq('Untuk membatasi percobaan login berulang dari satu IP atau akun, kita menggunakan...', 'To limit repeated login attempts from an IP or account, we apply...', [
                            ['id' => 'Rate Limiting', 'en' => 'Rate Limiting', 'correct' => true],
                            ['id' => 'CSS Minification', 'en' => 'CSS Minification', 'correct' => false],
                            ['id' => 'Lazy Loading', 'en' => 'Lazy Loading', 'correct' => false],
                            ['id' => 'Tree Shaking', 'en' => 'Tree Shaking', 'correct' => false],
                        ], 'Rate limiting memblokir brute-force dengan HTTP 429.', 'Rate limiting blocks brute force with HTTP 429.'),
                        $this->qTf('Validasi hanya di sisi browser (HTML5/JS) sudah cukup untuk mengamankan backend.', 'Client-side validation (HTML5/JS) alone is enough to secure the backend.', false, 'Penyerang dapat mengirim request HTTP langsung melewati browser.', 'Attackers can bypass client validation via direct HTTP requests.'),
                    ],
                ],
                'alter_ego' => [
                    'title_id' => 'Tantangan Alter Ego: Pertahanan Mendalam',
                    'title_en' => 'Alter Ego Challenge: Defense in Depth',
                    'description_id' => 'Uji skenario hardening aplikasi web dan kriptografi.',
                    'description_en' => 'Test web hardening and cryptographic defense scenarios.',
                    'questions' => [
                        $this->qMcq('Fungsi `hash_equals()` di PHP digunakan saat membandingkan token rahasia untuk mencegah...', 'PHP\'s `hash_equals()` prevents which attack when comparing secret tokens?', [
                            ['id' => 'Timing Attack', 'en' => 'Timing Attack', 'correct' => true],
                            ['id' => 'Clickjacking', 'en' => 'Clickjacking', 'correct' => false],
                            ['id' => 'DNS Spoofing', 'en' => 'DNS Spoofing', 'correct' => false],
                            ['id' => 'ARP Poisoning', 'en' => 'ARP Poisoning', 'correct' => false],
                        ], 'Perbandingan constant-time mencegah kebocoran panjang kecocokan.', 'Constant-time comparison leaks no timing side-channel.'),
                        $this->qShort('Header HTTP yang mencegah situs disematkan di iframe situs lain (Clickjacking) adalah X-Frame-...', 'The HTTP header preventing Clickjacking inside foreign iframes is X-Frame-...', 'Options', 'X-Frame-Options: DENY atau SAMEORIGIN.', 'X-Frame-Options: DENY or SAMEORIGIN.'),
                        $this->qTf('Atribut cookie `SameSite=Lax` atau `Strict` membantu memitigasi serangan CSRF.', 'Cookie attribute `SameSite=Lax` or `Strict` helps mitigate CSRF attacks.', true, 'Membatasi pengiriman cookie pada request lintas situs.', 'Restricts cookie transmission on cross-site requests.'),
                        $this->qMcq('Apa tujuan menambahkan "salt" unik pada setiap hash password?', 'Why add a unique "salt" to every password hash?', [
                            ['id' => 'Mencegah serangan Rainbow Table dan hash identik untuk password sama', 'en' => 'Defeat Rainbow Tables and ensure identical passwords yield different hashes', 'correct' => true],
                            ['id' => 'Memperkecil ukuran database', 'en' => 'Shrink database size', 'correct' => false],
                            ['id' => 'Mengizinkan password kosong', 'en' => 'Allow empty passwords', 'correct' => false],
                            ['id' => 'Menghilangkan kebutuhan HTTPS', 'en' => 'Eliminate HTTPS', 'correct' => false],
                        ], 'Salt acak membuat precomputed table tidak berguna.', 'Random salts render precomputed rainbow tables useless.'),
                        $this->qTf('Menyimpan file upload pengguna langsung di `public/` tanpa validasi MIME dan rename nama file berisiko RCE/XSS.', 'Storing unvalidated user uploads directly in `public/` with original filenames risks RCE/XSS.', true, 'Selalu validasi MIME, ukuran, dan generate nama file acak.', 'Always validate MIME, size, and randomize filenames.'),
                        $this->qMcq('Celah SSRF (Server-Side Request Forgery) terjadi ketika...', 'SSRF (Server-Side Request Forgery) occurs when...', [
                            ['id' => 'Server mengambil URL dari input pengguna tanpa validasi sehingga bisa mengakses jaringan internal', 'en' => 'The server fetches user-supplied URLs without validation, reaching internal networks', 'correct' => true],
                            ['id' => 'Browser memuat font dari Google', 'en' => 'Browsers load Google Fonts', 'correct' => false],
                            ['id' => 'Database kehabisan koneksi', 'en' => 'Database runs out of connections', 'correct' => false],
                            ['id' => 'User lupa password', 'en' => 'User forgets password', 'correct' => false],
                        ], 'Blokir IP internal/metadata cloud pada fitur fetch URL.', 'Block internal/cloud-metadata IPs on URL fetchers.'),
                        $this->qShort('Algoritma hashing password pemenang Password Hashing Competition yang direkomendasikan OWASP adalah...', 'The OWASP-recommended password hashing algorithm winner is...', 'Argon2', 'Argon2id tahan terhadap serangan GPU/ASIC.', 'Argon2id resists GPU/ASIC cracking.'),
                        $this->qTf('HTTPS sudah cukup untuk melindungi aplikasi dari SQL Injection.', 'HTTPS alone protects an application against SQL Injection.', false, 'HTTPS mengenkripsi transport, bukan query database.', 'HTTPS encrypts transport, not database queries.'),
                        $this->qMcq('Header `Strict-Transport-Security` (HSTS) memaksa browser untuk...', 'The `Strict-Transport-Security` (HSTS) header forces browsers to...', [
                            ['id' => 'Selalu berkomunikasi lewat HTTPS ke domain tersebut', 'en' => 'Always connect via HTTPS to that domain', 'correct' => true],
                            ['id' => 'Memblokir semua gambar', 'en' => 'Block all images', 'correct' => false],
                            ['id' => 'Menghapus localStorage', 'en' => 'Clear localStorage', 'correct' => false],
                            ['id' => 'Menjalankan WebAssembly', 'en' => 'Execute WebAssembly', 'correct' => false],
                        ], 'HSTS mencegah serangan downgrade HTTP.', 'HSTS prevents SSL stripping / HTTP downgrade attacks.'),
                        $this->qTf('Validasi Mass Assignment di Laravel (`$fillable`) mencegah user menyisipkan kolom sensitif seperti `role=admin`.', 'Laravel Mass Assignment protection (`$fillable`) prevents users from injecting sensitive fields like `role=admin`.', true, 'Hanya atribut dalam `$fillable` yang boleh diisi lewat `create()`/`update()`.', 'Only `$fillable` attributes can be mass-assigned.'),
                    ],
                ],
            ],
            'deck' => [
                'title_id' => 'Kartu Kilat Keamanan Siber',
                'title_en' => 'Cybersecurity Flashcards',
                'description_id' => '20 konsep kunci keamanan web dan kriptografi.',
                'description_en' => '20 core web security and cryptography concepts.',
                'cards' => $this->buildGenericCards([
                    ['XSS (Cross-Site Scripting)', 'XSS (Cross-Site Scripting)', 'Injeksi skrip berbahaya ke halaman web; dicegah dengan output escaping.', 'Injecting malicious scripts into pages; prevented via output escaping.', null],
                    ['CSRF', 'CSRF', 'Memaksa browser korban mengirim aksi tidak sah; dicegah token CSRF + SameSite.', 'Forcing victim browsers to perform unwanted actions; mitigated via CSRF tokens.', null],
                    ['SQL Injection', 'SQL Injection', 'Manipulasi query lewat input; dicegah dengan Prepared Statements.', 'Query manipulation via input; prevented with Prepared Statements.', null],
                    ['IDOR', 'IDOR', 'Akses tidak sah dengan menebak ID objek; dicegah dengan Policy/ownership check.', 'Unauthorized access by tampering object IDs; stopped by Policy checks.', null],
                    ['Bcrypt / Argon2id', 'Bcrypt / Argon2id', 'Algoritma hashing lambat dengan salt untuk mengamankan password.', 'Salted, slow password-hashing algorithms resistant to cracking.', null],
                    ['Salt', 'Salt', 'Data acak unik per pengguna yang dicampur sebelum hashing password.', 'Unique random bytes mixed per user before password hashing.', null],
                    ['HttpOnly Cookie', 'HttpOnly Cookie', 'Melarang JavaScript membaca cookie sensitif lewat document.cookie.', 'Blocks JavaScript from reading sensitive cookies via document.cookie.', null],
                    ['SameSite Cookie', 'SameSite Cookie', 'Membatasi pengiriman cookie pada permintaan lintas situs.', 'Controls cookie sending on cross-site requests.', null],
                    ['HSTS', 'HSTS', 'Memaksa browser selalu menggunakan HTTPS untuk domain.', 'Instructs browsers to exclusively use HTTPS.', null],
                    ['CSP', 'CSP', 'Content Security Policy: daftar sumber skrip/gaya yang diizinkan browser.', 'Content Security Policy: allowlists trusted script/style origins.', null],
                    ['Least Privilege', 'Least Privilege', 'Memberi akun hanya hak akses minimal yang diperlukan tugasnya.', 'Granting accounts only the minimum permissions needed.', null],
                    ['Mass Assignment', 'Mass Assignment', 'Kerentanan saat payload request langsung mengisi kolom terlarang; dicegah $fillable.', 'Vulnerability where payloads overwrite protected columns; stopped by $fillable.', null],
                    ['Rate Limiting', 'Rate Limiting', 'Membatasi jumlah request per menit untuk mencegah brute-force & spam.', 'Capping requests per minute to stop brute-force and spam.', null],
                    ['Timing Attack', 'Timing Attack', 'Menebak rahasia dari selisih waktu perbandingan string; dicegah hash_equals().', 'Inferring secrets from comparison timing; mitigated via hash_equals().', null],
                    ['Clickjacking', 'Clickjacking', 'Menyembunyikan tombol di balik iframe transparan; dicegah X-Frame-Options.', 'Deceiving clicks inside hidden iframes; prevented via X-Frame-Options.', null],
                    ['SSRF', 'SSRF', 'Membuat server mengakses URL internal sensitif atas nama penyerang.', 'Tricking the server into fetching internal/private URLs.', null],
                    ['Symmetric vs Asymmetric', 'Symmetric vs Asymmetric', 'Simetris memakai 1 kunci (AES); Asimetris memakai pasangan public/private (RSA).', 'Symmetric uses 1 shared key (AES); Asymmetric uses public/private pairs.', null],
                    ['Zero Trust', 'Zero Trust', 'Jangan percaya otomatis meski dari jaringan internal; verifikasi setiap akses.', 'Never implicitly trust internal traffic; verify every request.', null],
                    ['MFA (Multi-Factor Auth)', 'MFA (Multi-Factor Auth)', 'Kombinasi dua atau lebih faktor: sesuatu yang diketahui, dimiliki, atau biometrik.', 'Combining 2+ factors: knowledge, possession, or inherence.', null],
                    ['Secret Hygiene', 'Secret Hygiene', 'Jangan pernah commit API key, DB password, atau APP_KEY ke repositori Git.', 'Never commit API keys, DB passwords, or APP_KEY to Git.', null],
                ]),
            ],
        ];
    }

    private function aiCourse(int $catId, int $teacherId): array
    {
        return [
            'category_id' => $catId,
            'teacher_id' => $teacherId,
            'slug' => 'dasar-ai-machine-learning',
            'title_id' => 'Dasar AI, Machine Learning & Rekayasa Prompt',
            'title_en' => 'AI Fundamentals, Machine Learning & Prompting',
            'subtitle_id' => 'Pahami cara kerja model ML, token LLM, embedding, dan evaluasi model.',
            'subtitle_en' => 'Understand ML workflows, LLM tokens, embeddings, and model evaluation.',
            'description_id' => 'Mengenal supervised vs unsupervised learning, vektor embedding, mekanisme attention pada Transformer, hingga teknik menyusun prompt yang akurat.',
            'description_en' => 'Explore supervised vs unsupervised learning, vector embeddings, Transformer attention, and structured prompt engineering.',
            'level' => 'beginner',
            'thumbnail' => 'cpu',
            'is_featured' => false,
            'estimated_hours' => 5,
            'rating_avg' => 4.89,
            'students_count' => 88,
            'modules' => [
                [
                    'title_id' => 'Konsep Inti Machine Learning',
                    'title_en' => 'Core Machine Learning Concepts',
                    'description_id' => 'Data latih, overfitting, dan metrik evaluasi.',
                    'description_en' => 'Training data, overfitting, and evaluation metrics.',
                    'lessons' => [
                        [
                            'slug' => 'supervised-vs-unsupervised',
                            'title_id' => 'Supervised vs Unsupervised Learning',
                            'title_en' => 'Supervised vs Unsupervised Learning',
                            'content_id' => "## Belajar Dari Data\n\n- **Supervised**: Data memiliki label (klasifikasi spam, prediksi harga).\n- **Unsupervised**: Menemukan pola tanpa label (clustering pelanggan).\n- **Reinforcement**: Agen belajar lewat reward dan penalti.",
                            'content_en' => "## Learning From Data\n\n- **Supervised**: Labeled data (spam classification, price prediction).\n- **Unsupervised**: Finding hidden structure without labels (clustering).\n- **Reinforcement**: Agents learn through rewards and penalties.",
                        ],
                        [
                            'slug' => 'overfitting-dan-train-test-split',
                            'title_id' => 'Overfitting, Underfitting & Train/Test Split',
                            'title_en' => 'Overfitting, Underfitting & Train/Test Split',
                            'content_id' => "## Generalisasi Model\n\nModel yang menghafal data latih mengalami **overfitting**—nilai tinggi saat latihan tapi gagal pada data baru.",
                            'content_en' => "## Model Generalization\n\nA model that memorizes training examples suffers from **overfitting**—scoring high in training yet failing on unseen data.",
                        ],
                    ],
                ],
                [
                    'title_id' => 'LLM, Embedding & Prompt Engineering',
                    'title_en' => 'LLMs, Embeddings & Prompt Engineering',
                    'description_id' => 'Bagaimana Transformer dan RAG bekerja di dunia nyata.',
                    'description_en' => 'How Transformers and RAG power real-world AI systems.',
                    'lessons' => [
                        [
                            'slug' => 'token-embedding-dan-rag',
                            'title_id' => 'Tokenisasi, Vektor Embedding & RAG',
                            'title_en' => 'Tokenization, Vector Embeddings & RAG',
                            'content_id' => "## Mengurangi Halusinasi\n\n**RAG (Retrieval-Augmented Generation)** mencari dokumen relevan menggunakan kesamaan vektor embedding sebelum menyusun jawaban.",
                            'content_en' => "## Grounding Answers\n\n**RAG (Retrieval-Augmented Generation)** retrieves relevant documents via vector similarity before generating answers.",
                        ],
                        [
                            'slug' => 'struktur-prompt-efektif',
                            'title_id' => 'Rekayasa Prompt Terstruktur & Temperature',
                            'title_en' => 'Structured Prompt Engineering & Temperature',
                            'content_id' => "## Pola Prompt Andal\n\nSertakan: Peran (Role), Konteks, Tugas jelas, Contoh (Few-Shot), dan Format Output.",
                            'content_en' => "## Reliable Prompt Patterns\n\nInclude: Role, Context, Clear Task, Examples (Few-Shot), and Output Schema.",
                        ],
                    ],
                ],
            ],
            'quizzes' => [
                'standard' => [
                    'title_id' => 'Kuis AI & Data Science',
                    'title_en' => 'AI & Data Science Quiz',
                    'description_id' => 'Uji pengetahuan dasar ML, overfitting, token, dan RAG.',
                    'description_en' => 'Test your grasp of ML basics, overfitting, tokens, and RAG.',
                    'questions' => [
                        $this->qMcq('Pembelajaran mesin dengan data yang sudah memiliki label jawaban disebut...', 'Machine learning using labeled target answers is called...', [
                            ['id' => 'Supervised Learning', 'en' => 'Supervised Learning', 'correct' => true],
                            ['id' => 'Unsupervised Learning', 'en' => 'Unsupervised Learning', 'correct' => false],
                            ['id' => 'Clustering', 'en' => 'Clustering', 'correct' => false],
                            ['id' => 'Dimensionality Reduction', 'en' => 'Dimensionality Reduction', 'correct' => false],
                        ], 'Supervised Learning mempelajari pemetaan input ke label.', 'Supervised Learning maps inputs to known labels.'),
                        $this->qTf('Overfitting terjadi ketika model terlalu menghafal data latih sehingga performanya buruk pada data uji.', 'Overfitting happens when a model memorizes training data and generalizes poorly to test data.', true, 'Gunakan validation split dan regularisasi untuk mencegah overfitting.', 'Use validation splits and regularization to mitigate overfitting.'),
                        $this->qShort('Singkatan dari Retrieval-Augmented Generation adalah...', 'The acronym for Retrieval-Augmented Generation is...', 'RAG', 'RAG menyuntikkan fakta relevan ke konteks model.', 'RAG injects retrieved facts into model context.'),
                        $this->qMcq('Parameter `temperature` rendah (mis. 0.1) pada LLM menghasilkan output yang...', 'A low `temperature` (e.g., 0.1) in an LLM produces outputs that are...', [
                            ['id' => 'Lebih deterministik dan fokus', 'en' => 'More deterministic and focused', 'correct' => true],
                            ['id' => 'Sangat acak dan liar', 'en' => 'Wildly random', 'correct' => false],
                            ['id' => 'Lebih panjang 10x', 'en' => '10x longer', 'correct' => false],
                            ['id' => 'Tanpa tanda baca', 'en' => 'Without punctuation', 'correct' => false],
                        ], 'Temperature rendah memilih token berprobabilitas tertinggi.', 'Low temperature favors high-probability tokens.'),
                        $this->qTf('Token pada LLM selalu identik 1-banding-1 dengan satu kata utuh.', 'An LLM token is always strictly equal to one full word.', false, 'Satu kata bisa terpecah menjadi beberapa sub-word token.', 'Words may split into multiple sub-word tokens.'),
                        $this->qMcq('Teknik memberikan beberapa contoh input-output di dalam prompt disebut...', 'Providing a few input-output examples inside a prompt is called...', [
                            ['id' => 'Few-Shot Prompting', 'en' => 'Few-Shot Prompting', 'correct' => true],
                            ['id' => 'Zero-Day Prompting', 'en' => 'Zero-Day Prompting', 'correct' => false],
                            ['id' => 'Gradient Descent', 'en' => 'Gradient Descent', 'correct' => false],
                            ['id' => 'Backpropagation', 'en' => 'Backpropagation', 'correct' => false],
                        ], 'Few-shot membantu model mengikuti format dan gaya yang diharapkan.', 'Few-shot guides the model on expected structure.'),
                        $this->qShort('Arsitektur neural network di balik LLM modern yang diperkenalkan tahun 2017 adalah...', 'The neural network architecture powering modern LLMs (2017) is...', 'Transformer', 'Transformer mengandalkan mekanisme Self-Attention.', 'Transformers rely on Self-Attention.'),
                        $this->qTf('Data test boleh dicampurkan ke dalam pelatihan model agar skor akurasi terlihat tinggi.', 'Test data should be mixed into training so accuracy looks higher.', false, 'Itu adalah Data Leakage yang merusak validitas evaluasi.', 'That causes Data Leakage and invalidates evaluation.'),
                        $this->qMcq('Representasi numerik makna semantik teks dalam ruang multidimensi disebut...', 'Numerical representations of semantic text meaning in vector space are...', [
                            ['id' => 'Embeddings', 'en' => 'Embeddings', 'correct' => true],
                            ['id' => 'Cookies', 'en' => 'Cookies', 'correct' => false],
                            ['id' => 'Migrations', 'en' => 'Migrations', 'correct' => false],
                            ['id' => 'Checksums', 'en' => 'Checksums', 'correct' => false],
                        ], 'Embedding memungkinkan pencarian berdasarkan kesamaan makna.', 'Embeddings enable semantic similarity search.'),
                        $this->qTf('K-Means adalah salah satu algoritma Unsupervised Learning untuk clustering.', 'K-Means is an Unsupervised Learning algorithm used for clustering.', true, 'K-Means mengelompokkan data berdasarkan kedekatan jarak.', 'K-Means groups points by cluster centroid proximity.'),
                    ],
                ],
                'alter_ego' => [
                    'title_id' => 'Tantangan Alter Ego: Evaluasi & Arsitektur AI',
                    'title_en' => 'Alter Ego Challenge: AI Evaluation & Architecture',
                    'description_id' => 'Uji ketajaman seputar Precision/Recall, Attention, dan Fine-tuning vs RAG.',
                    'description_en' => 'Challenge yourself on Precision/Recall, Attention, and Fine-tuning vs RAG.',
                    'questions' => [
                        $this->qMcq('Pada data deteksi fraud yang sangat tidak seimbang (99% normal, 1% fraud), metrik mana yang paling menyesatkan jika dipakai sendirian?', 'On imbalanced fraud data (99% normal, 1% fraud), which single metric is most misleading?', [
                            ['id' => 'Accuracy', 'en' => 'Accuracy', 'correct' => true],
                            ['id' => 'F1-Score', 'en' => 'F1-Score', 'correct' => false],
                            ['id' => 'Precision-Recall AUC', 'en' => 'Precision-Recall AUC', 'correct' => false],
                            ['id' => 'Recall', 'en' => 'Recall', 'correct' => false],
                        ], 'Model yang menebak semua normal tetap mendapat 99% accuracy.', 'Predicting all-normal still yields 99% accuracy.'),
                        $this->qShort('Metrik rata-rata harmonik antara Precision dan Recall adalah ...-Score.', 'The harmonic mean of Precision and Recall is the ...-Score.', 'F1', 'F1-Score menyeimbangkan Precision dan Recall.', 'F1-Score balances Precision and Recall.'),
                        $this->qTf('Cosine Similarity sering digunakan untuk mengukur kemiripan dua vektor embedding.', 'Cosine Similarity is commonly used to measure similarity between two embedding vectors.', true, 'Mengukur sudut antar vektor tanpa terpengaruh panjang absolut.', 'Measures angle alignment between vectors.'),
                        $this->qMcq('Kapan RAG lebih disarankan daripada Fine-Tuning?', 'When is RAG preferred over Fine-Tuning?', [
                            ['id' => 'Saat pengetahuan sering berubah dan perlu kutipan fakta terbaru', 'en' => 'When knowledge changes frequently and needs up-to-date citations', 'correct' => true],
                            ['id' => 'Saat ingin mengganti seluruh bahasa OS', 'en' => 'When replacing the OS kernel', 'correct' => false],
                            ['id' => 'Saat tidak ada dokumen sama sekali', 'en' => 'When no documents exist', 'correct' => false],
                            ['id' => 'Saat ingin menghapus tokenisasi', 'en' => 'When removing tokenization', 'correct' => false],
                        ], 'RAG mudah diperbarui tanpa melatih ulang bobot model.', 'RAG updates knowledge instantly without retraining weights.'),
                        $this->qTf('Prompt Injection terjadi ketika input pengguna menyelipkan instruksi tersembunyi untuk membajak perilaku sistem LLM.', 'Prompt Injection occurs when user input embeds instructions attempting to hijack LLM behavior.', true, 'Selalu pisahkan instruksi sistem dan validasi output sebelum eksekusi aksi.', 'Separate system instructions and validate outputs before tool actions.'),
                        $this->qMcq('Algoritma optimasi yang memperbarui bobot neural network berlawanan arah gradien loss adalah...', 'The optimization algorithm updating neural weights opposite the loss gradient is...', [
                            ['id' => 'Gradient Descent', 'en' => 'Gradient Descent', 'correct' => true],
                            ['id' => 'Quick Sort', 'en' => 'Quick Sort', 'correct' => false],
                            ['id' => 'Dijkstra', 'en' => 'Dijkstra', 'correct' => false],
                            ['id' => 'Round Robin', 'en' => 'Round Robin', 'correct' => false],
                        ], 'Gradient Descent meminimalkan fungsi loss secara iteratif.', 'Gradient Descent iteratively minimizes the loss function.'),
                        $this->qShort('Batas jumlah token yang dapat diproses LLM dalam satu panggilan disebut Context ...', 'The maximum tokens an LLM can process in one call is the Context ...', 'Window', 'Context Window mencakup input prompt dan output.', 'Context Window covers both input and output tokens.'),
                        $this->qTf('Halusinasi LLM berarti model mengarang fakta dengan nada penuh percaya diri.', 'LLM hallucination means the model fabricates facts confidently.', true, 'Grounding dengan RAG dan verifikasi menurunkan risiko halusinasi.', 'Grounding via RAG and verification lowers hallucination risk.'),
                        $this->qMcq('Fungsi aktivasi modern populer di hidden layer neural network yang mengembalikan `max(0, x)` adalah...', 'The popular neural activation function returning `max(0, x)` is...', [
                            ['id' => 'ReLU', 'en' => 'ReLU', 'correct' => true],
                            ['id' => 'MD5', 'en' => 'MD5', 'correct' => false],
                            ['id' => 'HTML', 'en' => 'HTML', 'correct' => false],
                            ['id' => 'UUID', 'en' => 'UUID', 'correct' => false],
                        ], 'Rectified Linear Unit (ReLU).', 'Rectified Linear Unit (ReLU).'),
                        $this->qTf('Confusion Matrix membandingkan True Positive, False Positive, True Negative, dan False Negative.', 'A Confusion Matrix compares True Positives, False Positives, True Negatives, and False Negatives.', true, 'Membantu menganalisis jenis kesalahan klasifikasi secara detail.', 'Helps diagnose classification errors in detail.'),
                    ],
                ],
            ],
            'deck' => [
                'title_id' => 'Kartu Kilat AI & Machine Learning',
                'title_en' => 'AI & Machine Learning Flashcards',
                'description_id' => '20 konsep penting AI, ML, LLM, dan rekayasa prompt.',
                'description_en' => '20 essential AI, ML, LLM, and prompt engineering concepts.',
                'cards' => $this->buildGenericCards([
                    ['Supervised Learning', 'Supervised Learning', 'Belajar dari pasangan data input dan label target yang diketahui.', 'Learning from labeled input-output pairs.', null],
                    ['Unsupervised Learning', 'Unsupervised Learning', 'Menemukan struktur atau klaster pada data tanpa label.', 'Discovering patterns or clusters in unlabeled data.', null],
                    ['Overfitting', 'Overfitting', 'Model terlalu menghafal data latih sehingga gagal pada data baru.', 'Model memorizes training noise and generalizes poorly.', null],
                    ['Underfitting', 'Underfitting', 'Model terlalu sederhana sehingga gagal menangkap pola dasar data.', 'Model is too simple to capture underlying data patterns.', null],
                    ['Data Leakage', 'Data Leakage', 'Informasi data uji bocor ke proses pelatihan sehingga metrik tidak valid.', 'Test data leaks into training, inflating evaluation scores.', null],
                    ['Precision vs Recall', 'Precision vs Recall', 'Precision: ketepatan tebakan positif; Recall: cakupan kasus positif yang tertangkap.', 'Precision: positive prediction accuracy; Recall: true positive coverage.', null],
                    ['F1-Score', 'F1-Score', 'Rata-rata harmonik Precision dan Recall untuk data tidak seimbang.', 'Harmonic mean of Precision and Recall for imbalanced datasets.', null],
                    ['Gradient Descent', 'Gradient Descent', 'Optimasi bobot iteratif untuk meminimalkan fungsi error/loss.', 'Iterative weight optimization minimizing the loss function.', null],
                    ['ReLU', 'ReLU', 'Fungsi aktivasi max(0, x) yang cepat dan mengurangi vanishing gradient.', 'Activation max(0, x) reducing vanishing gradient issues.', null],
                    ['Transformer', 'Transformer', 'Arsitektur berbasis Self-Attention yang menjadi dasar LLM modern.', 'Self-Attention architecture powering modern LLMs.', null],
                    ['Token', 'Token', 'Potongan teks (kata/sub-kata) yang menjadi unit pemrosesan LLM.', 'Text unit (word or sub-word) processed by an LLM.', null],
                    ['Context Window', 'Context Window', 'Total kapasitas token (input + output) yang diingat model sekaligus.', 'Maximum token span (input + output) attended to at once.', null],
                    ['Temperature', 'Temperature', 'Parameter pengatur kreativitas vs determinisme sampling token.', 'Controls randomness vs determinism during token sampling.', null],
                    ['Embedding', 'Embedding', 'Vektor angka padat yang merepresentasikan makna semantik teks.', 'Dense numeric vector capturing semantic meaning.', null],
                    ['Cosine Similarity', 'Cosine Similarity', 'Metrik kemiripan arah dua vektor embedding.', 'Metric measuring directional similarity between two vectors.', null],
                    ['RAG', 'RAG', 'Retrieval-Augmented Generation: mencari referensi faktual sebelum menjawab.', 'Retrieval-Augmented Generation: grounding answers in retrieved docs.', null],
                    ['Few-Shot Prompting', 'Few-Shot Prompting', 'Menyertakan contoh input-output di prompt untuk mengarahkan model.', 'Providing input-output examples inside the prompt.', null],
                    ['Hallucination', 'Hallucination', 'Model menghasilkan informasi salah atau fiktif dengan nada yakin.', 'Model generates fabricated information confidently.', null],
                    ['Prompt Injection', 'Prompt Injection', 'Serangan input yang mencoba menimpa instruksi sistem LLM.', 'Input crafted to override system instructions.', null],
                    ['Human-in-the-Loop', 'Human-in-the-Loop', 'Menjaga pengawasan dan persetujuan manusia pada keputusan berisiko tinggi.', 'Keeping human review on high-stakes AI decisions.', null],
                ]),
            ],
        ];
    }

    private function buildGenericCards(array $items): array
    {
        return array_map(fn ($row) => [
            'front_id' => $row[0],
            'front_en' => $row[1],
            'back_id' => $row[2],
            'back_en' => $row[3],
            'code' => $row[4] ?? null,
        ], $items);
    }
}
