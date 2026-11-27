<?php

$actual = $this->atlas
    ->select(StudentMapper::CLASS)
    ->where('student_fn < ?', 'D')
    ->with([
        'degree',
        'enrollments' => function ($q) {
            $q->orderBy(['course_subject', 'course_number']);
        },
    ])->fetchRecordSet()->getArrayCopy();
