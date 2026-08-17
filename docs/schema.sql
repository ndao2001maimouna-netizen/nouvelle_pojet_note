CREATE TABLE eleves(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR (50)NOT NULL,
    matricule VARCHAR(50)NOT NULL,
    dateNaissance DATE 
);

CREATE TABLE classes(
    id SERIAL PRIMARY KEY,
    nomClasse VARCHAR(50) NOT NULL
);

CREATE TABLE responsables(
    id SERIAL PRIMARY KEY,
    eleve_id INT REFERENCES eleves(id),
    tel VARCHAR(50) NOT NULL

);

CREATE TABLE etablissements(
    id SERIAL PRIMARY KEY,
    nomEtablissement VARCHAR(50) NOT NULL
);

CREATE TABLE anneScolaires(
     id SERIAL PRIMARY KEY,
     annee INT 
);

CREATE TABLE inscriptions(
    id SERIAL PRIMARY KEY,
    anneScolaire_id INT REFERENCES anneScolaires(id),
     eleve_id INT REFERENCES eleves(id),
     classe_id INT REFERENCES  classes(id)

);

CREATE TABLE reinscriptions(
    id SERIAL PRIMARY KEY,
    anneScolaire_id INT REFERENCES anneScolaires(id),
     eleve_id INT REFERENCES eleves(id),
     classe_id INT REFERENCES  classes(id)

);

CREATE TABLE utilisateurs(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL
);

CREATE TABLE role(
    id SERIAL PRIMARY KEY,
    nomRole VARCHAR(50) NOT NULL,
    utilisateur_id INT REFERENCES utilisateurs(id)
);