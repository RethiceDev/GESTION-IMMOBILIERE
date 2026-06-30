<x-mail::message>
# Bienvenue {{ $user->nom }} ! 🎉

Nous sommes ravis de vous accueillir sur IMMOSearch.  
Votre inscription a été effectuée avec succès.  

Vous pouvez dès maintenant vous connecter et commencer à utiliser votre tableau de bord pour gérer vos immobilisations.  

<x-mail::button :url="route('connexion')">
Se connecter
</x-mail::button>

Merci de nous avoir rejoint,<br>
Cordialement IMMOSearch
</x-mail::message>
