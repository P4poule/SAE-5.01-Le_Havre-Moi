# Application LeHavre&Moi

## Installer les dépendance nésésaire
Aller sur le site d'installation de Node.js : 
https://nodejs.org/en/download
Installer l'installer selon votre support 
## Comment déployer l'application

Mettre les information de votre bado dans un .env en copiant le contenu du ficher "env" : 
```
database.default.database = [nom de votre base de donnée] 
database.default.username = [utilistateur de votre bado]
database.default.password = [le mpd de l'utilisateur]
```

Aller a la racine du projet et exécuter :
```
php spark migrate
php spark db:seed DatabaseSeeder
npm install
php spark serve
```
*ne fermez pas le terminal !*

Puis vous pourrez acceder au site via l'adresse : 
http://localhost:8080
