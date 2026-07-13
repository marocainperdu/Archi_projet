import getpass

from soap_client import UserServiceClient


def print_users(users):
    if not users:
        print("Aucun utilisateur.")
        return
    for u in users:
        print(f"  [{u['id']}] {u['prenom']} {u['nom']} - login={u['login']} - role={u['role']}")


def admin_menu(client: UserServiceClient, token: str):
    while True:
        print("\n1. Lister les utilisateurs\n2. Ajouter un utilisateur\n3. Modifier un utilisateur\n"
              "4. Supprimer un utilisateur\n5. Quitter")
        choice = input("Choix : ").strip()

        if choice == "1":
            print_users(client.list_users(token))
        elif choice == "2":
            nom = input("Nom : ")
            prenom = input("Prénom : ")
            login = input("Login : ")
            password = getpass.getpass("Mot de passe : ")
            role = input("Rôle (EDITEUR/ADMINISTRATEUR) : ") or "EDITEUR"
            new_id = client.add_user(token, nom, prenom, login, password, role)
            print(f"Utilisateur créé avec l'id {new_id}.")
        elif choice == "3":
            user_id = int(input("Id à modifier : "))
            nom = input("Nom : ")
            prenom = input("Prénom : ")
            login = input("Login : ")
            role = input("Rôle (EDITEUR/ADMINISTRATEUR) : ") or "EDITEUR"
            client.modify_user(token, user_id, nom, prenom, login, role)
            print("Utilisateur modifié.")
        elif choice == "4":
            user_id = int(input("Id à supprimer : "))
            client.delete_user(token, user_id)
            print("Utilisateur supprimé.")
        elif choice == "5":
            break
        else:
            print("Choix invalide.")


def main():
    client = UserServiceClient()

    login = input("Login : ")
    password = getpass.getpass("Mot de passe : ")

    auth = client.authenticate(login, password)
    if not auth["success"]:
        print("Authentification échouée.")
        return

    print(f"Bienvenue {login} ({auth['role']}).")

    if auth["role"] != "ADMINISTRATEUR":
        print("Seuls les administrateurs peuvent gérer les utilisateurs.")
        return

    token = getpass.getpass("Jeton d'accès (généré depuis la page admin du site) : ")
    admin_menu(client, token)


if __name__ == "__main__":
    main()
