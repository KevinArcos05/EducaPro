<?php
function can_grade(){ $u=user();return $u && $u['role']==='instructor' && (bool)one('SELECT user_id FROM grading_authority WHERE user_id=?',[$u['id']]); }
function grader(){if(!can_grade())fail('Solo la cuenta autorizada puede gestionar actividades y notas',403);}
function academic_activity($id){$a=one('SELECT * FROM activities WHERE id=?',[$id]);if(!$a)fail('Actividad inexistente',404);return $a;}
function academic_course($id){if(!one('SELECT id FROM courses WHERE id=?',[$id]))fail('Curso inexistente',404);if(can_grade())return null;return enrollment($id);}
function academic_file($id){$s=one('SELECT s.*,e.student_id FROM submissions s JOIN enrollments e ON e.id=s.enrollment_id WHERE s.id=?',[$id]);if(!$s)fail('Archivo inexistente',404);$u=user();if(!can_grade()&&(!$u||$u['role']!=='student'||(int)$u['id']!==(int)$s['student_id']))fail('Acceso denegado',403);if(!can_grade()){ $a=academic_activity($s['activity_id']); enrollment($a['course_id']); }if($s['mime']==='application/x-learnup-complete')fail('Esta actividad no tiene archivo',404);header('Content-Type: application/octet-stream');header('X-Content-Type-Options: nosniff');header('Content-Disposition: attachment; filename="entrega-'.(int)$id.'.'.(['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png'][$s['mime']]??'bin').'"');echo $s['content'];exit;}

function activity_progress($course,$enrollment,$subject=0){
 if(!$subject) subjects_for($course);
 $sql='SELECT COUNT(a.id) total, COUNT(CASE WHEN s.mime IN (\'application/pdf\',\'image/jpeg\',\'image/png\') AND OCTET_LENGTH(s.content)>0 THEN s.id END) delivered FROM activities a LEFT JOIN submissions s ON s.activity_id=a.id AND s.enrollment_id=?';
 $args=[$enrollment];
 if($subject){$sql.=' JOIN subject_activities sa ON sa.activity_id=a.id AND sa.subject_id=?';$args[]=$subject;}
 $sql.=' WHERE a.course_id=?';$args[]=$course;
 $r=one($sql,$args);$total=(int)$r['total'];$done=(int)$r['delivered'];
 return ['progress'=>$total?round(100*$done/$total,2):0,'activity_total'=>$total,'activity_delivered'=>$done];
}
