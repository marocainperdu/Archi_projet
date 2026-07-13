from zeep import Client

from config import WSDL_URL


class UserServiceClient:
    def __init__(self, wsdl_url: str = WSDL_URL):
        self._client = Client(wsdl_url)

    def authenticate(self, login: str, password: str):
        result = self._client.service.authenticate(login=login, password=password)
        return {"success": result.success, "role": result.role, "id": result.id}

    def list_users(self, token: str):
        users = self._client.service.listUsers(token=token) or []
        return [
            {"id": u.id, "nom": u.nom, "prenom": u.prenom, "login": u.login, "role": u.role}
            for u in users
        ]

    def add_user(self, token: str, nom: str, prenom: str, login: str, password: str, role: str) -> int:
        return self._client.service.addUser(
            token=token, nom=nom, prenom=prenom, login=login, password=password, role=role
        )

    def modify_user(self, token: str, user_id: int, nom: str, prenom: str, login: str, role: str) -> bool:
        return self._client.service.modifyUser(
            token=token, id=user_id, nom=nom, prenom=prenom, login=login, role=role
        )

    def delete_user(self, token: str, user_id: int) -> bool:
        return self._client.service.deleteUser(token=token, id=user_id)
