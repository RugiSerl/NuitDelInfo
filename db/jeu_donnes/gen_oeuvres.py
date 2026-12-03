"""
Génère tables/t_oeuvreExpo_oxp.csv et télécharge les pochettes d'album
dans images/oeuvres/<oxp_code>.<extension>.

Script autonome : toutes les données (titres, dates, artistes) sont dans
la liste OEUVRES ci-dessous, aucun fichier externe n'est nécessaire.
Dépendance optionnelle : Pillow (pip install pillow) pour créer une image
de remplacement quand aucune pochette n'est trouvée.

SCRIPT GÉNÉRÉ PAR CLAUDE !!!
"""
import csv
import difflib
import hashlib
import json
import mimetypes
import os
import re
import secrets
import string
import textwrap
import time
import unicodedata
import urllib.error
import urllib.request
from urllib.parse import urlencode, urlparse

# ----------------------------------------------------------------------
# Configuration
# ----------------------------------------------------------------------
OEUVRES_CSV = "tables/t_oeuvreExpo_oxp.csv"
IMAGES_DIR = "images/oeuvres"       # dossier de destination des pochettes
TAILLE_CODE = 12
IMAGE_ABSENTE = "NULL"              # valeur de oxp_image si aucune image n'est disponible
GENERER_PLACEHOLDER = True          # crée une image générique si Pillow est installé
USER_AGENT = "Mozilla/5.0 (compatible; ExpoMusicaleBot/1.0)"

EXT_PAR_MIME = {
    "image/jpeg": ".jpg",
    "image/jpg": ".jpg",
    "image/png": ".png",
    "image/gif": ".gif",
    "image/webp": ".webp",
}

# ----------------------------------------------------------------------
# Données : (oxp_id, oxp_intitule, oxp_date, artiste)
# artiste = None  ->  oeuvre fictive, aucune recherche de pochette
# ----------------------------------------------------------------------
OEUVRES = [
    (1, "Get Lucky", "2013-04-19", "Daft Punk"),
    (2, "Gust of Wind", "2014-10-07", "Pharrell Williams"),
    (3, "Hypnotize", "2022-03-22", "Feint"),
    (4, "Time to Pretend (Remix)", "2008-09-02", "MGMT"),
    (5, "Hypersonic", "2021-11-12", "DragonForce"),
    (6, "Fallen Angel", "2019-06-14", "Dreamcatcher"),
    (7, "Electro Rush", "2018-05-20", None),
    (8, "Mind Control", "2016-08-10", None),
    (9, "GHOST (Fox Stevenson Remix)", "2020-03-15", "Camellia"),
    (10, "Speedrave Chaos", "2004-11-05", None),
    (11, "Liquid Dreams", "2017-09-22", "Feint"),
    (12, "Lose Yourself to Dance", "2013-08-13", "Daft Punk"),
    (13, "Electric Energy", "2021-04-16", None),
    (14, "Skyline Velocity", "2019-11-08", None),
    (15, "Symphonic Power", "2020-02-14", None),
    (16, "Nightmare Junction", "2018-09-28", None),
    (17, "Cybernetic Overdrive", "2017-06-30", None),
    (18, "Hardcore Assault", "2015-12-10", None),
    (19, "Psychadelic Waves", "2016-07-22", None),
    (20, "Melodic Convergence", "2021-01-15", None),
    (21, "Vocal Shock", "2019-08-03", None),
    (22, "Sonic Breakdown", "2018-03-19", None),
    (23, "French Touch Odyssey", "2014-05-11", None),
    (24, "Groove Dimension", "2013-12-01", None),
    (25, "Echoes of Tomorrow", "2022-06-17", None),
    (26, "Bassline Horizon", "2020-10-09", None),
    (27, "Anarchy Beats", "2017-04-14", None),
    (28, "Digital Resonance", "2019-02-22", None),
    (29, "Thunderstorm Metal", "2021-08-06", None),
    (30, "Japanese Rock Revolution", "2020-05-29", None),
    (31, "Subphonic Pressure", "2018-11-23", None),
    (32, "Cosmic Journey", "2015-10-16", None),
    (33, "Rhythm & Beat", "2016-04-08", None),
    (34, "Synthwave Memories", "2022-01-14", None),
    (35, "High Voltage Gabber", "2006-09-18", None),
    (36, "Alternative Fusion", "2021-07-02", None),
    (37, "Symphonic Chaos", "2019-04-26", None),
    (38, "Fast & Furious Rhythms", "2018-01-12", None),
    (39, "Melodic Storm", "2020-12-04", None),
    (40, "Infinite Pulse", "2022-09-30", None),
    (41, "Phosphor", "2015-03-20", "Feint"),
    (42, "Through the Valley", "2017-09-15", "DragonForce"),
    (43, "Bystander", "2021-12-10", "Dreamcatcher"),
    (44, "Exit This Earth's Atomosphere", "2016-04-28", "Camellia"),
    (45, "24 Hour Drive-Thru (Acoustic)", "2020-02-14", "Origami Angel"),
    (46, "Anima", "2013-05-10", "Xi"),
    (47, "Tunnel303", "2002-11-20", "DJ Sharpnel"),
    (48, "No Surprises", "1997-12-12", "Radiohead"),
    (49, "Unholy Confessions", "2003-09-09", "Avenged Sevenfold"),
    (50, "Elephant", "2012-07-26", "Tame Impala"),
    (51, "Iime", "2020-07-01", "Minami"),
    (52, "Tarot", "2017-01-13", "Aether Realm"),
    (53, "Digital Love", "2001-06-11", "Daft Punk"),
    (54, "Freedom", "2015-06-30", "Pharrell Williams"),
    (55, "All Eyes on Me", "2021-08-01", "Fox Stevenson"),
    (56, "Wolf & Raven", "2001-09-05", "Sonata Arctica"),
    (57, "Free in the Knowledge", "2022-04-20", "The Smile"),
    (58, "Man Right Now", "2013-08-02", "Jagwar Ma"),
    (59, "Play", "2019-12-04", "Band-Maid"),
    (60, "Civilization", "2011-03-28", "Justice"),
    (61, "Vagabond", "2019-05-17", "Feint"),
    (62, "The Game", "2014-08-18", "DragonForce"),
    (63, "Flyers", "2021-09-29", "Dreamcatcher"),
    (64, "Spinning", "2019-09-13", "Camellia"),
    (65, "Doctor Whom (Live)", "2019-06-21", "Origami Angel"),
    (66, "Valhalla", "2015-08-28", "Xi"),
    (67, "Pumpin' J-Core", "2008-03-15", "DJ Sharpnel"),
    (68, "Daydreaming", "2016-05-06", "Radiohead"),
    (69, "Afterlife", "2007-01-29", "Avenged Sevenfold"),
    (70, "Lost in Yesterday", "2020-01-08", "Tame Impala"),
    (71, "Waiting for Rain", "2020-05-27", "Minami"),
    (72, "King of Cups", "2020-05-01", "Aether Realm"),
    (73, "Da Funk", "1995-05-08", "Daft Punk"),
    (74, "Come Get It Bae", "2014-03-17", "Pharrell Williams"),
    (75, "Sandblast", "2013-02-22", "Fox Stevenson"),
    (76, "Kingdom for a Heart", "1999-09-09", "Sonata Arctica"),
    (77, "Thin Thing", "2022-05-09", "The Smile"),
    (78, "Exercise", "2013-04-05", "Jagwar Ma"),
    (79, "Choose Me", "2018-09-05", "Band-Maid"),
    (80, "DVNO", "2008-05-19", "Justice"),
    (81, "Vision", "2018-03-02", "Feint"),
    (82, "Valley of the Damned", "2003-05-28", "DragonForce"),
    (83, "PIRI", "2019-02-13", "Dreamcatcher"),
    (84, "Nasty * Nasty * Spell", "2018-10-25", "Camellia"),
    (85, "The Title Track", "2019-11-15", "Origami Angel"),
    (86, "Solar Storm", "2012-12-31", "Xi"),
    (87, "J-Core Revolution", "2007-08-17", "DJ Sharpnel"),
    (88, "High and Dry", "1995-02-27", "Radiohead"),
    (89, "A Little Piece of Heaven", "2007-10-30", "Avenged Sevenfold"),
    (90, "Eventually", "2015-07-17", "Tame Impala"),
    (91, "Defective", "2019-01-30", "Minami"),
    (92, "Craft and the Giant", "2017-03-31", "Aether Realm"),
    (93, "Robot Rock", "2005-04-11", "Daft Punk"),
    (94, "Marilyn Monroe (Acoustic)", "2014-06-15", "Pharrell Williams"),
    (95, "Go 23", "2019-09-20", "Fox Stevenson"),
    (96, "Paid in Full", "2007-04-27", "Sonata Arctica"),
    (97, "Skrting on the Surface", "2022-03-17", "The Smile"),
    (98, "Uncertainty", "2013-06-10", "Jagwar Ma"),
    (99, "Real Existence", "2016-05-18", "Band-Maid"),
    (100, "Audio, Video, Disco.", "2011-09-26", "Justice"),
]


# ----------------------------------------------------------------------
# Génération du code
# ----------------------------------------------------------------------
def random_string(taille=10):
    caracteres = string.ascii_letters + string.digits
    return "".join(secrets.choice(caracteres) for _ in range(taille))


def code_unique(codes_existants: set) -> str:
    code = random_string(TAILLE_CODE)
    while code in codes_existants:
        code = random_string(TAILLE_CODE)
    codes_existants.add(code)
    return code


# ----------------------------------------------------------------------
# Comparaison de titres / artistes (pour valider les résultats d'API)
# ----------------------------------------------------------------------
def normaliser(texte: str) -> str:
    texte = unicodedata.normalize("NFKD", texte)
    texte = "".join(c for c in texte if not unicodedata.combining(c)).lower()
    return re.sub(r"[^a-z0-9]+", " ", texte).strip()


def titre_recherche(titre: str) -> str:
    """Retire les mentions entre parenthèses : (Remix), (Acoustic), (Live)..."""
    return re.sub(r"\s*\([^)]*\)", "", titre).strip()


def titres_proches(a: str, b: str, seuil: float = 0.8) -> bool:
    a, b = normaliser(titre_recherche(a)), normaliser(titre_recherche(b))
    return difflib.SequenceMatcher(None, a, b).ratio() >= seuil


def artiste_correspond(attendu: str, trouve: str) -> bool:
    a, t = normaliser(attendu), normaliser(trouve)
    if difflib.SequenceMatcher(None, a, t).ratio() >= 0.75:
        return True
    return f" {a} " in f" {t} "   # gère les "feat." et collaborations


# ----------------------------------------------------------------------
# Recherche de pochettes (Deezer, puis iTunes en secours)
# ----------------------------------------------------------------------
def get_json(url: str, tentatives: int = 3):
    requete = urllib.request.Request(url, headers={"User-Agent": USER_AGENT})
    for essai in range(1, tentatives + 1):
        try:
            with urllib.request.urlopen(requete, timeout=15) as reponse:
                return json.load(reponse)
        except urllib.error.HTTPError as e:
            if e.code in (429, 503) and essai < tentatives:
                time.sleep(2 * essai)
                continue
            return None
        except (urllib.error.URLError, TimeoutError, OSError, ValueError):
            if essai < tentatives:
                time.sleep(1)
                continue
            return None
    return None


def pochette_deezer(artiste: str, titre: str):
    base = titre_recherche(titre)
    for q in (f'artist:"{artiste}" track:"{base}"', f"{artiste} {base}"):
        data = get_json("https://api.deezer.com/search?" + urlencode({"q": q, "limit": 10}))
        for r in (data or {}).get("data", []):
            if titres_proches(r["title"], titre) and artiste_correspond(artiste, r["artist"]["name"]):
                album = r.get("album", {})
                return album.get("cover_xl") or album.get("cover_big")
        time.sleep(0.2)
    return None


def pochette_itunes(artiste: str, titre: str):
    params = {"term": f"{artiste} {titre_recherche(titre)}", "entity": "song",
              "limit": 10, "country": "FR"}
    data = get_json("https://itunes.apple.com/search?" + urlencode(params))
    for r in (data or {}).get("results", []):
        if titres_proches(r.get("trackName", ""), titre) and artiste_correspond(artiste, r.get("artistName", "")):
            return r["artworkUrl100"].replace("100x100bb", "1000x1000bb")
    return None


def trouver_pochette(artiste: str, titre: str):
    for source in (pochette_deezer, pochette_itunes):
        url = source(artiste, titre)
        if url:
            return url
    return None


# ----------------------------------------------------------------------
# Téléchargement / image de remplacement
# ----------------------------------------------------------------------
def telecharger_image(url: str, code: str, tentatives: int = 3):
    """Télécharge `url` dans IMAGES_DIR/<code><ext>. Retourne le chemin ou None."""
    os.makedirs(IMAGES_DIR, exist_ok=True)
    requete = urllib.request.Request(url, headers={"User-Agent": USER_AGENT})
    for essai in range(1, tentatives + 1):
        try:
            with urllib.request.urlopen(requete, timeout=15) as reponse:
                content_type = reponse.headers.get_content_type()
                if not content_type.startswith("image/"):
                    print(f"   ! Pas une image ({content_type}) : {url}")
                    return None
                ext = (EXT_PAR_MIME.get(content_type)
                       or mimetypes.guess_extension(content_type)
                       or os.path.splitext(urlparse(url).path)[1].lower()
                       or ".jpg")
                chemin = os.path.join(IMAGES_DIR, code + ext).replace("\\", "/")
                with open(chemin, "wb") as f:
                    f.write(reponse.read())
                return chemin
        except urllib.error.HTTPError as e:
            if e.code == 429 and essai < tentatives:
                time.sleep(2 * essai)
                continue
            print(f"   ! HTTP {e.code} : {url}")
            return None
        except (urllib.error.URLError, TimeoutError, OSError) as e:
            if essai < tentatives:
                time.sleep(1)
                continue
            print(f"   ! Échec ({e}) : {url}")
            return None
    return None


def generer_placeholder(code: str, titre: str):
    """Image carrée de couleur unie avec le titre, si Pillow est disponible."""
    try:
        from PIL import Image, ImageDraw, ImageFont
    except ImportError:
        return None

    os.makedirs(IMAGES_DIR, exist_ok=True)
    h = hashlib.sha256(code.encode()).digest()
    fond = (40 + h[0] % 120, 40 + h[1] % 120, 40 + h[2] % 120)
    taille = 600
    img = Image.new("RGB", (taille, taille), fond)
    draw = ImageDraw.Draw(img)
    try:
        police = ImageFont.load_default(size=44)
    except TypeError:                       # Pillow < 10.1
        police = ImageFont.load_default()

    lignes = textwrap.wrap(titre, width=16)
    hauteur_ligne = 56
    y = (taille - hauteur_ligne * len(lignes)) // 2
    for ligne in lignes:
        largeur = draw.textlength(ligne, font=police)
        draw.text(((taille - largeur) / 2, y), ligne, fill=(255, 255, 255), font=police)
        y += hauteur_ligne

    chemin = os.path.join(IMAGES_DIR, code + ".png").replace("\\", "/")
    img.save(chemin)
    return chemin


# ----------------------------------------------------------------------
# Génération de la table
# ----------------------------------------------------------------------
def gen_oeuvres():
    res = []
    codes = set()
    sans_pochette = []

    for oxp_id, titre, date, artiste in OEUVRES:
        oxp_code = code_unique(codes)
        print(f"[{oxp_id}] {titre}")

        chemin = None
        if artiste:
            url = trouver_pochette(artiste, titre)
            if url:
                chemin = telecharger_image(url, oxp_code)
            else:
                print(f"   ! Aucune pochette trouvée ({artiste})")
            time.sleep(0.3)   # on ménage les API
        else:
            print("   - Oeuvre sans artiste, pas de recherche")

        if chemin is None:
            sans_pochette.append((oxp_id, artiste, titre))
            if GENERER_PLACEHOLDER:
                chemin = generer_placeholder(oxp_code, titre)

        res.append([oxp_id, oxp_code, chemin or IMAGE_ABSENTE, titre, date])

    print(f"\n{len(res) - len(sans_pochette)}/{len(res)} pochettes téléchargées.")
    if sans_pochette:
        print("Sans pochette téléchargée :")
        for oxp_id, artiste, titre in sans_pochette:
            print(f"  - {oxp_id} | {artiste or '(fictive)'} | {titre}")
    return res


def write_oeuvres():
    oeuvres = gen_oeuvres()
    os.makedirs(os.path.dirname(OEUVRES_CSV), exist_ok=True)
    with open(OEUVRES_CSV, "w", encoding="utf-8", newline="") as f:
        writer = csv.writer(f)
        writer.writerow(["oxp_id", "oxp_code", "oxp_image", "oxp_intitule", "oxp_date"])
        writer.writerows(oeuvres)
    return oeuvres


if __name__ == "__main__":
    if not os.path.isfile(OEUVRES_CSV):
        write_oeuvres()
    else:
        print(f"{OEUVRES_CSV} existe déjà : supprime-le pour le régénérer.")