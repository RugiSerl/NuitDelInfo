NB_TICKETS=1000
NB_VISITEURS=200
import os
import random
from datetime import datetime, timedelta
import secrets
import string
import csv

commentaires = [
    "Une exposition passionnante qui retrace à merveille la diversité des genres, du power metal à la French Touch !",
    "J'ai adoré découvrir les débuts de la scène J-core et l'histoire des pionniers du genre.",
    "Les anecdotes sur la création des titres cultes de Daft Punk et Radiohead sont vraiment saisissantes.",
    "Superbe mise en valeur des artistes de liquid drum and bass, les extraits sonores sont d'une excellente qualité.",
    "Très belle immersion dans l'univers visuel et musical des groupes de K-pop et de rock japonais.",
    "Une scénographie moderne et interactive qui rend hommage aussi bien aux légendes du metal qu'aux producteurs électro.",
    "Un voyage musical captivant ! J'ai particulièrement apprécié la section consacrée aux collaborations entre artistes.",
    "Riche en découvertes, cette exposition permet de comprendre l'évolution des musiques électroniques depuis les années 2000.",
    "Les visuels des pochettes d'albums exposés sont magnifiques, un grand bravo aux organisateurs.",
    "Une expérience sonore immersive indispensable pour tous les passionnés de musique indépendante et de rock alternatif.",
    "Excellente rétrospective sur les musiques de jeux vidéo et les rythmes arcade.",
    "La section dédiée au metal mélodique finlandais m'a donné des frissons.",
    "J'ai découvert des artistes de speedcore incroyables grâce à cette visite.",
    "Un parcours très bien pensé qui fait le pont entre underground et succès mondiaux.",
    "La qualité des casques audio mis à disposition rend l'écoute très agréable.",
    "C'est impressionnant de voir comment la French Touch a influencé tant de producteurs.",
    "Une rétrospective dynamique qui plaira aussi bien aux connaisseurs qu'aux curieux.",
    "J'ai beaucoup aimé l'espace interactif permettant de mixer quelques extraits d'auteurs connus.",
    "Une belle mise en lumière des talents de la scène rock et métal actuelle.",
    "Les explications traduites en plusieurs langues rendent l'exposition très accessible.",
    "On ne voit pas le temps passer tant la sélection des morceaux est riche.",
    "Un hommage vibrant à la culture pop et aux musiques synthétiques des années 80 à nos jours.",
    "Les textes descriptifs sont clairs, précis et pleins d'anecdotes captivantes.",
    "Très belle expérience sensorielle entre lumières, visuels et sonorités percutantes.",
    "La zone consacrée aux musiques de drum and bass est tout simplement électrisante.",
    "Une scénographie soignée qui met parfaitement en valeur chaque pochette d'album.",
    "Bravo pour la représentativité des artistes internationaux et des scènes indépendantes.",
    "Une opportunité unique d'écouter des morceaux rares dans des conditions optimales.",
    "La variété des styles présentés prouve à quel point la musique n'a pas de frontières.",
    "Une visite mémorable que je recommanderai à tous mes amis mélomanes.",
    "J'ai adoré la partie sur l'évolution des synthétiseurs vintage dans le funk et la pop.",
    "Chaque salle réserve une surprise musicale différente, c'est très stimulant.",
    "Les duels de guitares virtuels dans la section power metal sont impressionnants.",
    "Un événement réussi qui donne envie de réécouter tous ces albums à la maison.",
    "Une très belle passerelle entre la musique électronique européenne et la scène asiatique.",
    "Les archives d'interviews d'artistes apportent un vrai plus à l'exposition.",
    "Les effets visuels synchronisés avec la musique créent une atmosphère envoûtante.",
    "Une immersion totale dans les sous-genres méconnus du hardcore et du gabber.",
    "Un moment de pure nostalgie pour tous les fans des débuts du rock alternatif.",
    "C'était formidable d'en apprendre davantage sur la composition des morceaux épiques.",
    "La clarté des panneaux explicatifs rend la visite fluide et instructive.",
    "Une exposition vibrante qui célèbre l'énergie brute du punk et du hard rock.",
    "J'ai particulièrement apprécié le focus sur les collaborations internationales.",
    "Un régal pour les oreilles et pour les yeux du début à la fin.",
    "La richesse du catalogue d'œuvres présenté est vraiment impressionnante.",
    "Une ambiance chaleureuse et une programmation sonore irréprochable.",
    "On ressort de cette exposition avec une playlist remplie de nouvelles découvertes.",
    "Le travail de recherche sur les origines de chaque morceau est remarquable.",
    "Une fusion réussie entre histoire de la musique et technologies immersives.",
    "Rien à redire, l'organisation et le choix des artistes sont parfaits.",
    "Un panorama complet qui rend justice aux producteurs de l'ombre.",
    "Les bornes d'écoute individuelles sont très bien intégrées dans le décor.",
    "Très belle rétrospective sur l'essor du J-rock et du visual kei à travers les décennies.",
    "La mise en scène de la section metalcore est particulièrement réussie.",
    "Des explications passionnantes sur la conception des lignes de basse iconiques.",
    "Une exposition qui donne autant de place aux petites pépites qu'aux grands tubes.",
    "Superbe mise en espace des instruments et des visuels originaux.",
    "J'ai redécouvert des morceaux de mon enfance sous un nouvel angle.",
    "Une expérience culturelle rafraîchissante et extrêmement bien documentée.",
    "Une plongée palpitante dans l'univers fascinant des musiques à haut tempo.",
    "On apprécie la possibilité d'en apprendre plus sur chaque morceau via la traduction.",
    "Un grand bravo aux curateurs pour cette sélection d'œuvres audacieuse et variée.",
    "La scénographie lumineuse s'accorde parfaitement avec les morceaux synthwave.",
    "Un véritable hommage au talent des compositeurs et des arrangeurs.",
    "Les extraits live permettent de ressentir l'énergie des concerts sur place.",
    "Une visite enrichissante qui casse les préjugés sur les musiques électroniques complexes.",
    "Les détails sur la production des titres disco-funk sont passionnants.",
    "Une scénographie immersive qui nous transporte directement dans les studios d'enregistrement.",
    "Les passionnés de rock psychédélique y trouveront largement leur compte.",
    "Un parcours fluide et captivant où chaque étape réserve son lot de pépites.",
    "Une exposition originale qui se démarque par la diversité de ses thématiques.",
    "La qualité sonore dans chaque zone de la galerie est tout simplement bluffante.",
    "Une excellente opportunité de se cultiver tout en écoutant de la super musique.",
    "J'ai adoré l'angle historique choisi pour aborder la musique électro-pop.",
    "Les anecdotes sur les coulisses des enregistrements sont parfois très amusantes.",
    "Un très bel hommage à la créativité des artistes de la scène alternative.",
    "La scénographie est d'une élégance remarquable avec ses lignes modernes.",
    "Une exposition qui réussit à faire vibrer les visiteurs de toutes les générations.",
    "Superbe présentation des pochettes d'albums emblématiques en grand format.",
    "Des découvertes surprenantes sur les connexions entre le folk et le metal mélodique.",
    "Une ambiance sonore maîtrisée qui évite toute cacophonie entre les salles.",
    "Les archives visuelles et vidéo ajoutent une profondeur incroyable au parcours.",
    "Une véritable claque visuelle et auditive pour les amateurs de grosses basses.",
    "Les panneaux d'information sont très instructifs sans être trop denses.",
    "Un voyage à travers les époques et les sous-genres musicaux d'une grande cohérence.",
    "L'espace réservé au k-pop rock propose une mise en scène particulièrement dynamique.",
    "On ressent toute la passion des concepteurs à travers la sélection des morceaux.",
    "Une belle initiative pour promouvoir la diversité culturelle musicale.",
    "Un équilibre parfait entre morceaux très populaires et titres underground réservés aux initiés.",
    "L'utilisation de la technologie audio offre une sensation d'immersion totale.",
    "Une visite inspirante pour tous ceux qui aiment créer ou produire de la musique.",
    "J'ai particulièrement aimé les analyses sur la construction des refrains accrocheurs.",
    "Une exposition mémorable qui montre la richesse des musiques indépendantes.",
    "L'espace consacré aux musiques de rythme est d'un dynamisme incroyable.",
    "Une très belle synthèse de l'évolution des techniques de mixage au fil des ans.",
    "Les témoignages d'artistes intégrés dans le parcours apportent une vraie valeur ajoutée.",
    "Une rétrospective captivante sur les figures majeures de la French Touch.",
    "Chaque morceau est accompagné d'un contexte historique très éclairant.",
    "Une visite parfaite pour se vider la tête et s'immerger dans de belles mélodies.",
    "On repart avec des étoiles plein les yeux et plein d'idées de morceaux à réécouter.",
    "Une plongée fascinante dans la culture des clubs et des festivals d'Europe.",
    "Les juxtapositions entre musique acoustique et électronique sont très pertinentes.",
    "Une excellente mise en valeur des talents de la scène internationale.",
    "Les casques interactifs fonctionnent à la perfection et la qualité audio est au rendez-vous.",
    "Une scénographie futuriste qui colle parfaitement avec les sonorités synthétiques.",
    "Un lieu de découverte idéal pour élargir ses horizons musicaux.",
    "Les amoureux du drum and bass ne seront absolument pas déçus du voyage.",
    "Une rétrospective riche en émotions qui rappelle d'excellents souvenirs de concert.",
    "La présentation des instruments de musique sur place est un vrai plus.",
    "Une exposition rythmée où l'on ne ressent aucune baisse de régime.",
    "Les détails techniques sur le mastering des vinyles sont très bien vulgarisés.",
    "Une belle expérience à vivre en famille ou entre amis passionnés de son.",
    "Les contrastes entre le calme de la liquid DnB et la fureur du speedcore sont saisissants.",
    "Un grand bravo pour ce travail de conservation et de mise en valeur du patrimoine musical.",
    "Les couleurs et les lumières des salles rendent l'atmosphère vraiment magique.",
    "Une approche pédagogique et ludique qui séduira même les plus jeunes.",
    "Une collection impressionnante d'œuvres rassemblées dans un même espace.",
    "On apprécie la possibilité d'écouter les titres complets sur les bornes.",
    "Une exposition qui rend un hommage mérité aux pionniers de la musique sur ordinateur.",
    "Les sections consacrées au rock asiatique ouvrent une belle fenêtre sur l'international.",
    "Une très belle énergie se dégage de l'ensemble de la galerie.",
    "Un parcours fluide qui permet d'évoluer à son propre rythme.",
    "Les amateurs de solos de guitare épiques seront comblés par la section metal.",
    "Une mise en récit très réussie de l'histoire des grands tubes pop-rock.",
    "Des effets sonores et visuels bien dosés sans jamais être étouffants.",
    "Une visite captivante du premier au dernier morceau présenté.",
    "On ressent un réel soin apporté à la sélection de chaque extrait sonore.",
    "Une exposition incontournable pour comprendre l'impact des sous-cultures musicales.",
    "Une magnifique célébration du pouvoir de rassemblement de la musique.",
    "Les commentaires textuels traduits apportent une réelle fluidité de lecture.",
    "Une plongée vibrante au cœur de la création artistique contemporaine.",
    "Un lieu d'exposition moderne qui donne envie de revenir pour une seconde visite.",
    "Les passionnés de vintage adoreront la partie sur les premières boîtes à rythmes.",
    "Une sélection exigeante mais très accessible qui fait plaisir à entendre.",
    "Une ambiance feutrée parfaite pour se concentrer sur l'écoute.",
    "Les parallèles entre musique électro et jeux vidéo sont remarquablement expliqués.",
    "Une belle démonstration de la richesse des mélodies dans les musiques extrêmes.",
    "Un moment suspendu hors du temps pour tous les amoureux du son.",
    "Les affiches et visuels de tournée exposés sont d'une beauté incroyable.",
    "Une très bonne organisation qui permet une circulation fluide dans les salles.",
    "Les explications sur la rythmique et les BPM sont particulièrement instructives.",
    "Un véritable coup de cœur pour cette exposition sonore hors du commun.",
    "Une opportunité formidable d'explorer des styles musicaux méconnus.",
    "La scénographie épurée met en valeur l'essentiel : la musique.",
    "Une expérience auditive de haut niveau qui tient toutes ses promesses.",
    "Les rétrospectives sur les carrières des artistes sont bien documentées.",
    "Un régal pour les yeux grâce aux projections visuelles captivantes.",
    "Une immersion réussie dans les atmosphères sombres du gothic et heavy metal.",
    "Des ateliers sonores ludiques qui complètent à merveille le parcours principal.",
    "Une belle occasion de redécouvrir des classiques sous un jour totalement nouveau.",
    "La variété des langues proposées pour les descriptions est très appréciable.",
    "Une visite inspirante qui prouve que la musique est en constante évolution.",
    "Les bornes d'écoute interactives sont intuitives et très réactives.",
    "Un bel hommage aux artistes qui ont marqué les deux dernières décennies.",
    "La scénographie lumineuse s'adapte en temps réel aux rythmes des morceaux.",
    "Une belle claque musicale qui donne envie de sortir danser.",
    "Des explications claires sur la différence entre les nombreux sous-genres électro.",
    "Une exposition très complète qui couvre une vaste palette d'émotions musicales.",
    "Un grand bravo pour la qualité du travail éditorial et scénographique.",
    "Les informations sur les procédés de composition sont captivantes.",
    "Une visite qui comblera tous les amateurs de découvertes audio.",
    "Une sélection pointue qui montre l'étendue du talent des producteurs indépendants.",
    "Des visuels à couper le souffle qui accompagnent idéalement la musique.",
    "Une expérience sonore immersive que l'on n'est pas près d'oublier.",
    "On apprécie le calme et le confort des espaces d'écoute.",
    "Une magnifique rétrospective sur le rôle des visuels dans l'industrie musicale.",
    "Chaque salle possède sa propre identité visuelle et sonore, c'est très réussi.",
    "Une excellente synthèse des grandes tendances musicales du début du siècle.",
    "Des enregistrements rares et des versions alternatives qui valent le détour.",
    "Un voyage sonore passionnant aux quatre coins de la planète.",
    "Une belle mise en lumière des femmes pionnières dans la musique électronique.",
    "Les panneaux explicatifs proposent une lecture à la fois simple et approfondie.",
    "Une expérience globale d'une grande qualité technique et artistique.",
    "Une visite idéale pour stimuler sa curiosité et enrichir sa culture générale.",
    "La partie sur les collaborations virtuelles est particulièrement d'actualité.",
    "Une exposition dynamique qui sait maintenir l'intérêt du visiteur du début à la fin.",
    "Des morceaux qui rappellent d'excellents souvenirs tout en faisant découvrir du neuf.",
    "Un véritable travail d'archéologie musicale mené avec brio.",
    "Les textures sonores sont d'une netteté incroyable grâce au matériel utilisé.",
    "Une très belle surprise qui dépasse toutes mes attentes initiales.",
    "Un espace culturel innovant qui donne toute sa place au son.",
    "Une exposition captivante qui plaira aussi bien aux jeunes qu'aux plus âgés.",
    "Des explications passionnantes sur la psychologie des mélodies accrocheuses.",
    "Une immersion sonore de qualité professionnelle à ne manquer sous aucun prétexte.",
    "Un magnifique panorama de la création musicale indépendante contemporaine.",
    "Le parcours scénographique est d'une grande cohérence artistique.",
    "Des extraits sonores choisis avec un soin tout particulier pour chaque genre.",
    "Une exposition vibrante qui donne envie de se plonger dans la production audio.",
    "Les passerelles entre arts visuels et création sonore sont très bien illustrées.",
    "Un grand moment de découverte culturelle au cœur des musiques actuelles.",
    "Une ambiance chaleureuse et stimulante qui incite à la flânerie auditive.",
    "Les passionnés de vinyles y trouveront une très belle sélection d'objets collector.",
    "Une belle mise en avant des scènes locales et émergentes.",
    "Des explications accessibles même pour ceux qui ne connaissent pas le solfège.",
    "Une expérience sensorielle riche qui sollicite autant l'ouïe que la vue.",
    "Un hommage sincère et documenté à la culture underground.",
    "Chaque recoin de l'exposition réserve une jolie surprise musicale.",
    "Une excellente opportunité de se plonger dans l'histoire des grands labels.",
    "Des installations immersives impressionnantes qui marquent les esprits.",
    "Une visite très agréable dans un cadre parfaitement aménagé.",
    "Les transitions entre les différentes époques de la musique sont très fluides.",
    "Une exposition qui prouve la vitalité de la scène musicale internationale.",
    "Des anecdotes fascinantes sur le travail en studio des grands groupes.",
    "Une scénographie soignée qui respecte le rythme de chaque visiteur.",
    "Une très belle façon de découvrir la richesse des sous-genres du rock.",
    "Les jeux de lumière en salle obscure créent une atmosphère fascinante.",
    "Un événement culturel marquant qui mérite un grand succès.",
    "Des explications claires sur l'utilisation des logiciels de DAO dans la musique.",
    "Une immersion dépaysante dans la scène pop et rock est-asiatique.",
    "Une exposition d'une grande générosité dans le contenu proposé.",
    "On ressort de la visite ressourcé et plein d'énergie positive.",
    "Une belle réflexion sur l'avenir de l'industrie musicale et du streaming.",
    "Les dispositifs audio sont hygiéniques, confortables et très performants.",
    "Un parcours pédagogique très bien construit pour les groupes et les scolaires.",
    "Une belle mise en valeur de la diversité des instruments du monde.",
    "Chaque piste sonore a été remastérisée pour l'événement avec un soin infini.",
    "Une exposition qui célèbre l'audace et l'expérimentation sonore.",
    "Un accueil formidable et un parcours d'une grande fluidité.",
    "Des explications captivantes sur l'évolution du tempo dans le speedcore.",
    "Une opportunité rare d'écouter des morceaux sur un système son très haut de gamme.",
    "Une exposition moderne, accessible et profondément inspirante.",
    "Les rétrospectives visuelles des pochettes vintage sont splendides.",
    "Un espace culturel novateur qui dépoussière l'approche de la musique au musée.",
    "Une immersion captivante dans le travail des ingénieurs du son.",
    "Une programmation riche qui fait la part belle aux genres méconnus.",
    "On se laisse porter par la musique d'une salle à l'autre avec grand plaisir.",
    "Des textes de présentation concis mais extrêmement informatifs.",
    "Une visite passionnante qui ravira tous les amoureux des bonnes vibrations.",
    "Une très belle harmonie entre la scénographie visuelle et les choix musicaux.",
    "Les anecdotes historiques apportent un éclairage captivant sur chaque morceau.",
    "Une exposition qui redonne envie d'aller écouter de la musique en live.",
    "Un grand coup de chapeau à l'équipe curatoriale pour cette réussite totale.",
    "La diversité des œuvres présentées est la vraie force de ce parcours.",
    "Une expérience auditive stimulante qui sort des sentiers battus.",
    "Des visuels haute définition qui subliment les illustrations d'albums.",
    "Une visite parfaite pour se cultiver tout en passant un moment relaxant.",
    "L'ambiance générale est à la fois conviviale et très enrichissante.",
    "Une très belle valorisation des métiers de l'ombre dans la musique.",
    "Une plongée fascinante dans les coulisses de la création des tubes mondiaux.",
    "Un événement à ne pas manquer pour tous les amateurs d'expériences immersives.",
    "Les explications sur la physique du son et les fréquences sont très abordables.",
    "Une exposition qui donne envie de partager ses découvertes avec ses proches.",
    "Un panorama complet des courants musicaux majeurs de notre siècle.",
    "Les projections vidéo ajoutent un côté très vivant à l'ensemble du parcours.",
    "Une magnifique aventure sonore à travers les époques et les sous-cultures.",
    "On apprécie le soin apporté au confort d'écoute dans chaque zone.",
    "Une très belle mise en lumière du travail des arrangeurs et des DJ.",
    "Des explications pertinentes sur l'impact de la musique sur nos émotions.",
    "Une visite dont on ressort avec une vision élargie de la création sonore.",
    "Un grand moment de partage autour de la passion du son sous toutes ses formes.",
    "Une exposition remarquablement conçue qui fera date dans le milieu musical.",
    "Les archives sonores inédites sont une vraie mine d'or pour les fans.",
    "Une belle opportunité d'en apprendre plus sur le matériel de studio vintage.",
    "La scénographie moderne offre un cadre idéal pour cette promenade auditive.",
    "Une expérience interactive réussie qui met le visiteur au cœur de l'action.",
    "Des textes explicatifs très bien rédigés et agréables à lire.",
    "Un hommage touchant aux artistes disparus qui ont marqué l'histoire de la musique.",
    "Une visite captivante où l'on découvre des pépites à chaque étape.",
    "La clarté du parcours permet de ne rien rater des œuvres exposées.",
    "Une immersion sonore d'une grande puissance émotionnelle.",
    "Des détails captivants sur l'influence des musiques traditionnelles dans le metal.",
    "Une exposition brillante qui mérite d'être vue et réentendue.",
    "Une belle démonstration de l'universalité du langage musical.",
    "Des installations esthétiques qui complètent à merveille la bande-son.",
    "Un événement réussi qui rassemble les passionnés de tous les horizons.",
    "Une très belle façon d'aborder la musique par le biais de l'histoire et de l'art.",
    "Les explications sur les signatures rythmiques complexes sont très claires.",
    "Une visite mémorable qui nous transporte loin du quotidien.",
    "Une exposition d'une grande richesse où la qualité est au rendez-vous.",
    "Un grand bravo pour cette mise en scène originale et immersive.",
    "Les passionnés de synthétiseurs trouveront leur bonheur dans cette visite.",
    "Une expérience culturelle complète qui fait du bien aux oreilles.",
    "Des extraits sonores parfaitement intégrés dans le parcours thématique.",
    "Une belle ouverture sur les sous-genres musicaux d'aujourd'hui et de demain.",
    "Une exposition captivante de la première à la dernière note de musique.",
    "Un événement marquant qui célèbre la passion du son avec brio.",
    "Des découvertes musicales marquantes que je n'aurais jamais faites ailleurs.",
    "Une scénographie impeccable pour un voyage sonore inoubliable.",
    "Une visite enrichissante que je recommanderai sans la moindre hésitation.",
    "Un hommage grandiose à la diversité de la création musicale moderne."

]

def random_date(annee_debut=2025, annee_fin=2026):
    date_debut = datetime(annee_debut, 1, 1, 0, 0, 0)
    date_fin = datetime(annee_fin, 12, 31, 23, 59, 59)
    delta_secondes = int((date_fin - date_debut).total_seconds())
    secondes_aleatoires = random.randint(0, delta_secondes)
    datetime_resultat = date_debut + timedelta(seconds=secondes_aleatoires)
    return datetime_resultat.strftime("%Y-%m-%d %H:%M:%S")

def random_string(taille=10):
    caracteres = string.ascii_letters + string.digits
    return "".join(secrets.choice(caracteres) for _ in range(taille))


def gen_tickets():
    res = []
    matricules = []
    for i in range(NB_TICKETS):
        tic_id = i+1
        cpt_id = random.randint(1,9)
        randint = random.randint(1,NB_TICKETS)
        if randint > NB_VISITEURS:
            vis_id="NULL"
        else:
            vis_id=randint
        tic_date = random_date(2025,2026)
        tic_mdp = random_string(15)
        tic_matricule = random_string(6)
        while tic_matricule in matricules:
            tic_matricule = random_string(6)
        matricules.append(tic_matricule)
        res.append([tic_id, cpt_id, vis_id, tic_date, tic_mdp, tic_matricule])
    return res

def gen_commentaires(tickets: list):
    res = []
    tic_id = 1
    for i in range(len(commentaires)):
        while tic_id < len(tickets) and tickets[tic_id][2] == "NULL": tic_id += 1
        if tic_id >= len(tickets): break
        res.append([tic_id, commentaires[i], tickets[tic_id][3], "A"])
        tic_id += 1
    return res

def write_tickets():
    tickets = gen_tickets()
    f = open("tables/t_ticket_tic.csv", "w")
    csv_file = csv.writer(f)
    csv_file.writerow(["tic_id","cpt_id","vis_id","tic_date","tic_mdp","tic_matricule"])
    csv_file.writerows(tickets)
    f.close()
    return tickets

def write_commentaires(tickets: list):
    c = gen_commentaires(tickets)
    f = open("tables/t_commentaire_com.csv", "w")
    csv_file = csv.writer(f)
    csv_file.writerow(["tic_id","com_contenu","com_date", "com_etat"])
    csv_file.writerows(c)
    f.close()

if __name__ == '__main__':
    if not os.path.isfile("./tables/t_ticket_tic.csv"):
        tickets = write_tickets()
        if not os.path.isfile("./tables/t_commentaire_com.csv"):
            write_commentaires(tickets)