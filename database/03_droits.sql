CREATE USER IF NOT EXISTS 'chapeaudent_app' @'%' IDENTIFIED BY 'A_REMPLACER';

CREATE USER IF NOT EXISTS 'chapeaudent_lecture' @'%' IDENTIFIED BY 'A_REMPLACER';

GRANT
SELECT,
INSERT
,
UPDATE,
DELETE ON chapeaudent_eval.* TO 'chapeaudent_app' @'%';

GRANT SELECT ON chapeaudent_eval.* TO 'chapeaudent_lecture' @'%';