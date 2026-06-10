

-- Cambio de Castellano a castellano
-- UPDATE materias SET materia = 'castellano' WHERE ID = 4;

-- p.nombre AS PROFESOR, m.materia AS MATERIA_ENCARGADA
SELECT * FROM profesores p, materias m
WHERE m.id_profesor = p.id;