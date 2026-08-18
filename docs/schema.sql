CREATE TABLE eleves(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR (50)NOT NULL,
    matricule VARCHAR(50)NOT NULL,
    dateNaissance DATE,
    transfere_id INT REFERENCES transferes(id), 
);

CREATE TABLE classes(
    id SERIAL PRIMARY KEY,
    nomClasse VARCHAR(50) NOT NULL
);

CREATE TABLE responsables(
    id SERIAL PRIMARY KEY,
     nom VARCHAR(50) NOT NULL,
    prenom VARCHAR (50)NOT NULL,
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
      responsable_id INT REFERENCES responsables(id), 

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

CREATE TABLE transferes(
    id SERIAL PRIMARY KEY,
    ecoleEntrant VARCHAR(50) NOT NULL,
    ecoleSortant VARCHAR(50) NOT NULL,

);