
PORTFOLIO
---------
id_portfolio (PK)
nom
formation

COMPETENCE
----------
id_competence (PK)
nom
description
id_portfolio (FK)

PROJET
------
id_projet (PK)
nom
description
id_portfolio (FK)
