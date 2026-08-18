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

CREATE Table inscriptions(
    id SERIAL PRIMARY KEY,
    id_eleve int REFERENCES eleves(id),
    id_annee int REFERENCES anneeScolaires(id),
    id_classe int REFERENCES classes(id),
    id_utilisateur int REFERENCES utilisateurs(id)
);


CREATE TABLE utilisateurs(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
     role_id int REFERENCES roles(id)
);

CREATE TABLE roles(
    id SERIAL PRIMARY KEY,
    nomRole VARCHAR(50) NOT NULL,
   
);

CREATE TABLE transferes(
    id SERIAL PRIMARY KEY,
    ecoleEntrant VARCHAR(50) NOT NULL,
    ecoleSortant VARCHAR(50) NOT NULL,
    statut varchar(30) check(statut in ('EN ATTENTE', 'INSCRIT', 'NON AFFECTE'))

);

