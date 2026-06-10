SELECT * FROM alumnos,especialidades 
WHERE alumnos.id_especialidad = especialidades.id 
ORDER BY RAND() 
LIMIT 1