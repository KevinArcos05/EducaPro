<?php
require __DIR__.'/config.php';
session_start();
$db=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function q($sql,$args=[]){global $db;$s=$db->prepare($sql);$s->execute($args);return $s;}
function one($sql,$args=[]){return q($sql,$args)->fetch();}
function all($sql,$args=[]){return q($sql,$args)->fetchAll();}
function fail($message,$status=400){throw new RuntimeException($message,$status);}
function user(){return isset($_SESSION['uid'])?one('SELECT id,name,email,role FROM users WHERE id=?',[$_SESSION['uid']]):false;}
function role($r){$u=user();if(!$u||$u['role']!==$r)fail('Acceso no autorizado',403);return $u;}
function owner($id){$u=role('instructor');$c=one('SELECT * FROM courses WHERE id=? AND instructor_id=?',[$id,$u['id']]);if(!$c)fail('Curso no autorizado',403);return $c;}
function enrollment($id){$u=role('student');$e=one('SELECT * FROM enrollments WHERE course_id=? AND student_id=?',[$id,$u['id']]);if(!$e)fail('Debes inscribirte primero',403);if(!one("SELECT enrollment_id FROM admission_status WHERE enrollment_id=? AND status='approved'",[$e['id']]))fail('Tu matrícula todavía no está autorizada',403);return $e;}
function refresh($id){q('UPDATE enrollments e SET progress=COALESCE(100*(SELECT COUNT(*) FROM completions p JOIN lessons l ON l.id=p.lesson_id JOIN modules m ON m.id=l.module_id WHERE p.enrollment_id=e.id AND m.course_id=e.course_id)/NULLIF((SELECT COUNT(*) FROM lessons l JOIN modules m ON m.id=l.module_id WHERE m.course_id=e.course_id),0),0) WHERE e.course_id=?',[$id]);}
function required($d,$k){$v=trim((string)($d[$k]??''));if($v==='')fail('Completa '.$k);return $v;}
function urlfield($d,$k){$v=trim((string)($d[$k]??''));if($v!==''&&(!filter_var($v,FILTER_VALIDATE_URL)||!in_array(parse_url($v,PHP_URL_SCHEME),['http','https'])))fail('URL inválida');return $v;}
