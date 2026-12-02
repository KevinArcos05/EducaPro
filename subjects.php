<?php
function subject_access($id){$s=one('SELECT * FROM subjects WHERE id=?',[$id]);if(!$s)fail('Materia inexistente',404);$u=user();if(!$u)fail('Inicia sesión',401);if($u['role']==='student')$e=enrollment($s['course_id']);elseif(can_grade())$e=null;else{owner($s['course_id']);$e=null;}return [$s,$e];}
function subject_seed($s){$topics=['Introducción','Conceptos fundamentales','Aplicación práctica'];foreach($topics as $t)q('INSERT IGNORE INTO subject_lessons(subject_id,title,content) VALUES(?,?,?)',[$s['id'],$t,'Material inicial de '.$s['title'].'. Investiga los conceptos de esta unidad, prepara un resumen con ejemplos y consulta las actividades. Contenido de demostración editable.']);}
function subject_view($id){[$s,$e]=subject_access($id);subject_seed($s);seed_activities($s);$s['lessons']=all('SELECT l.*,EXISTS(SELECT 1 FROM subject_completions p WHERE p.lesson_id=l.id AND p.enrollment_id=?) completed FROM subject_lessons l WHERE subject_id=? ORDER BY id',[$e['id']??0,$id]);$s=array_merge($s,activity_progress($s['course_id'],$e['id']??0,$id));$s['average']=$e?one('SELECT AVG(t.grade) average FROM submissions t JOIN subject_activities a ON a.activity_id=t.activity_id WHERE a.subject_id=? AND t.enrollment_id=?',[$id,$e['id']])['average']:null;return $s;}

function seed_activities($s){
 global $db;
 $name=$s['title'];
 $specific=[
 'Fundamentos de programación'=>['Algoritmo de cálculo de notas','Variables y tipos de datos','Condicionales y ciclos','Diagrama de flujo de un problema'],
 'Desarrollo web'=>['Estructura HTML','Estilos CSS responsivos','Formulario con JavaScript','Sitio web de tres secciones'],
 'Bases de datos'=>['Modelo entidad-relación','Normalización de tablas','Consultas SELECT y JOIN','Diseño de una base académica'],
 'Proyecto integrador'=>['Definición del problema','Requisitos y prototipo','Implementación del proyecto','Informe de pruebas'],
 'Fundamentos de marketing'=>['Segmentación de clientes','Análisis de las cuatro P','Perfil del consumidor','Propuesta de valor'],
 'Marketing digital'=>['Auditoría de redes sociales','Calendario de contenidos','Diseño de campaña digital','Indicadores de rendimiento'],
 'Investigación de mercados'=>['Diseño de encuesta','Análisis de competencia','Interpretación de resultados','Informe de mercado'],
 'Estrategia y comunicación'=>['Análisis FODA','Identidad de marca','Plan de comunicación','Presentación de campaña'],
 'Fundamentos financieros'=>['Ingresos y egresos','Interés simple y compuesto','Plan de ahorro','Evaluación de alternativas'],
 'Contabilidad básica'=>['Clasificación de cuentas','Registro de transacciones','Balance de comprobación','Estado de resultados'],
 'Presupuestos y costos'=>['Presupuesto mensual','Costos fijos y variables','Punto de equilibrio','Control presupuestario'],
 'Análisis financiero'=>['Lectura de estados financieros','Indicadores de liquidez','Análisis de rentabilidad','Informe financiero']];
 $titles=$specific[$name]??['Conceptos de '.$name,'Investigación de un caso de '.$name,'Ejercicio aplicado de '.$name,'Proyecto final de '.$name];
 $topics=[];foreach($titles as $i=>$title){$instructions=['Explica los conceptos y presenta dos ejemplos propios.','Desarrolla un caso con datos o ejemplos y explica tu procedimiento.','Resuelve un ejercicio y documenta los resultados paso a paso.','Presenta una solución completa, conclusiones y evidencias.'];$topics[]=[$title,$instructions[$i].' Tema: '.$title.'. Adjunta tu trabajo en PDF, JPG o PNG (máximo 2 MB).','file'];}

 $db->beginTransaction();
 try {
 one('SELECT id FROM subjects WHERE id=? FOR UPDATE',[$s['id']]);
 foreach($topics as $i=>$t){
 $key='initial-v11-'.($i+1);
 if(one('SELECT a.id FROM activities a JOIN subject_activities sa ON sa.activity_id=a.id WHERE sa.subject_id=? AND a.seed_key=?',[$s['id'],$key]))continue;
 q('INSERT INTO activities(course_id,title,instructions,completion_mode,seed_key) VALUES(?,?,?,?,?)',[$s['course_id'],$t[0],$t[1],$t[2],$key]);
 q('INSERT INTO subject_activities(activity_id,subject_id) VALUES(?,?)',[$db->lastInsertId(),$s['id']]);
 }
 $db->commit();
 }catch(Throwable $ex){$db->rollBack();throw $ex;}
}
