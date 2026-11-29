<?php

$actual = $this->mapperLocator
    ->get(Student::CLASS)
    ->fetchRecordSet(
        [
            ['student_fn' => 'Anna', 'student_ln' => 'Alpha', 'student_mn' => 'Ash'],
            ['student_fn' => 'Betty', 'student_ln' => 'Beta', 'student_mn' => 'Birch'],
        ],
        [
            'degree',
            'gpa',
            'enrollments' => function ($q) {
                $q->orderBy('course_subject', 'course_number');
                $q->with(['course']);
            },
        ],
    )->getArrayCopy();
