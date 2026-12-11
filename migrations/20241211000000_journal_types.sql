INSERT INTO types_action (libelle) VALUES
('connexion_echouee'),
('changement_role'),
('reinitialisation_mdp'),
('verification_email'),
('refus_acces')
ON CONFLICT(libelle) DO NOTHING;
