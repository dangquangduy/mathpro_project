<?php
require_once 'models/Exam.php';
$exams = Exam::all($pdo);
require 'views/exam_list.php';