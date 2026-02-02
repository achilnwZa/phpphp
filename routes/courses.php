<?php
$result = getCourses();
renderView('courses', ['title' => 'Courses Information', 'result' => $result]);

?>