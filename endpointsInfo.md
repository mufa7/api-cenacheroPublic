Rol	Funcionalidades
ROLE_USER	- Consultar publicaciones públicas - Ver su perfil - Editar datos propios
ROLE_PRO	- Todo lo de USER - Acceso a funcionalidades avanzadas - Mi sitio personal
ROLE_ADMIN	- Todo lo anterior - Crear, editar, eliminar publicaciones - Gestionar usuarios



Endpoint	Método	Acceso	Descripción
/api/publications	GET	USER, PRO, ADMIN	Listado público de publicaciones
/api/publications/{id}	GET	USER, PRO, ADMIN	Ver detalle de una publicación
/api/admin/publications	POST	ADMIN	Crear publicación
/api/admin/publications/{id}	PUT	ADMIN	Editar publicación
/api/admin/publications/{id}	DELETE	ADMIN	Eliminar publicación
/api/user/profile	GET	USER, PRO, ADMIN	Ver perfil propio
/api/user/profile	PUT	USER, PRO, ADMIN	Editar perfil propio
/api/admin/users	GET	ADMIN	Listar usuarios
/api/admin/users/{id}	DELETE	ADMIN	Eliminar usuario



Rol	Ver publicaciones	Editar publicaciones	Ver perfil propio	Editar perfil propio	Ver otros usuarios
USER	✅	                ❌	                    ✅	                ✅	                    ❌
PRO	    ✅	                ❌	                    ✅	                ✅	                    ❌
ADMIN	✅	                ✅	                    ✅	                ✅	                    ✅