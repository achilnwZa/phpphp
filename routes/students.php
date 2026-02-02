<?php
$result = getStudents();
renderView('students', ['title' => 'Student Information', 'result' => $result]);