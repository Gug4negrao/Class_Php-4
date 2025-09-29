<?php
include_once 'Course.class.php';

$newCourse = new Course;

$newCourse->set_materia($_POST["materia"]);
$newCourse->set_professor($_POST["professor"]);
$newCourse->set_faculdade($_POST["faculdade"]);
$newCourse->set_qtdAlunos($_POST["qtdAlunos"]);
$newCourse->set_periodo($_POST["periodo"]);

echo nl2br ($newCourse->get_materia() ."<br>");
echo nl2br ($newCourse->get_professor() ."<br>");
echo nl2br ($newCourse->get_faculdade() ."<br>");
echo nl2br ($newCourse->get_qtdAlunos() ."<br>");
echo nl2br ($newCourse->get_periodo() ."<br>");

?>