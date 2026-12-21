---
title: Dokumentacija
description: Posojanje in najem predmetov
---

Ta vtičnik članom omogoča izposojo, rezervacijo in vračanje predmetov v lasti
društva, osebju pa njihovo upravljanje:

* katalog predmetov s fotografijami, ki ga je mogoče filtrirati glede na
  kategorijo in razpoložljivost,
* stran za vsak predmet s podrobnostmi, koledarjem razpoložljivosti in
  zgodovino,
* možnost izposoje za določeno število dni ali rezervacije za pozneje, z
  možnostjo določitve cene in kavcije,
* zahtevki, ki jih osebje lahko sprejme ali zavrne (če želite odobravati
  izposoje),
* e-poštna sporočila izposojevalcem, vključno z opomniki za vračilo in obvestili
  o zamudi,
* pregled zamujenih vračil, statistika in izvoz podatkov v formatu CSV za
  osebje,
* kartice predmetov, pripravljene za tiskanje, ki vsebujejo kodo QR za dostop do
  strani posameznega predmeta.

> **Opomba** — Ta stran opisuje različico ObjectsLend 3.0 za program Galette
> 1.4.
> 
> Uporabljate starejšo različico? Najprej preberite navodila za [nadgradnjo na
> različico 3.0](#upgrading-to-30).

## Namestitev

Najprej prenesite vtičnik:

* [Pridobite najnovejši vtičnik
  ObjectsLend!](https://github.com/galette-plugins/plugin-objectslend/releases/latest)
* [Pridobite nočno gradnjo vtičnika
  ObjectsLend!](https://galette.eu/download/plugins/galette-plugin-objectslend-dev.tar.bz2)

Razširite prenesen arhiv v imenik Galette `plugins`. Na primer v Linuxu
(zamenjajte `{url}` in `{version}` s pravilnimi vrednostmi):

```bash
$ cd /var/www/html/galette/plugins
$ wget {url}
$ tar xjvf galette-plugin-objectslend-{version}.tar.bz2
```

## Inicializacija baze podatkov

Za delovanje ta vtičnik potrebuje več tabel v bazi podatkov. Glejte [Vmesnik za
upravljanje vtičnikov
Galette](https://doc.galette.eu/en/master/plugins/index.html#plugins-managment).

In to je končano; vtičnik ObjectsLend je nameščen :)

## Začetek uporabe

Po namestitvi vtičnika se v meniju programa Galette pojavi skupina »Objects
lend«. Nastavitve najdete v meniju `Configuration` (Konfiguracija) pod razdelkom
`Plugin settings` (Nastavitve vtičnikov).

1. Določite [nastavitve](#preferences): kdo si lahko predmete izposodi in na
   kakšen način.
2. Ustvarite kategorije v razdelku `Object categories` (Kategorije predmetov)
   znotraj nastavitev vtičnika.
3. Dodajte predmete prek seznama `Objects list` (Seznam predmetov).

Za lažje spoznavanje vtičnika lahko naložite vzorčne podatke: dokler v sistemu
ni nobenega predmeta, je na dnu strani z nastavitvami na voljo gumb, ki
samodejno doda kategorije, lokacije hrambe in predmete ter ustvari nekaj izposoj
za obstoječe člane.

> **Opozorilo**
> 
> Vzorčnih podatkov ne nalagajte v sistem, ki ga dejansko uporabljate, saj bi se
> te izposoje prikazale v zgodovini vaših članov.

## Predmeti

### Kategorije

Predmeti so razvrščeni v kategorije. Vsaka kategorija lahko vključuje sliko in
podatek o **številu dni izposoje**, ki služi kot osnova za predlagani datum
vračila. Če ta podatek ni vnesen, sistem privzeto predlaga obdobje dveh dni.

![Obrazec za kategorijo](images/3.0/category_edit.png)

### Dodajanje predmeta

Obvezen je le vnos imena. Polja, ki ostanejo prazna, se na seznamih in spletnih
straneh ne prikažejo.

![Obrazec za predmet](images/3.0/object_edit.png)

* **Cena** predstavlja vrednost predmeta. Člani tega podatka ne vidijo. **Cena
  izposoje** je znesek, ki ga plača izposojevalec – bodisi enkratno bodisi na
  podlagi **cene na dan izposoje** za vsak dan posebej. Štejeta se prvi in
  zadnji dan: za obdobje od 16. do 18. v mesecu se plačajo trije dnevi.
* **Cena izposoje** je znesek, ki ga plača izposojevalec – bodisi enkratno
  bodisi, v primeru **cene na dan izposoje**, za vsak dan posebej. Prvi in
  zadnji dan se oba štejeta: za obdobje od 16. do 18. dne se plačajo trije
  dnevi.
* **Varščina** je prikazana pred izposojo, osebje pa je opozorjeno, da jo mora
  ob vračilu predmeta vrniti. Varščina se nikoli ne beleži kot prispevek.
* **Dimenzije** se vpisujejo v prosto besedilno polje; zraven navedite tudi
  mersko enoto.
* **Lokacija hrambe** označuje, kje se predmet nahaja. Lokacije se urejajo v
  razdelku `Lokacije hrambe` v meniju vtičnika; uporabne so predvsem takrat, ko
  predmete hranite na več različnih mestih.
* **V vzdrževanju**: predmet trenutno ni na voljo za izposojo (zaradi popravila,
  čiščenja, manjkajočega dela ...), vendar ga je mogoče rezervirati za pozneje.
* **Aktiven**: če predmet ni več v uporabi (je prodan, podarjen, uničen ...),
  počistite to polje. Predmeta ni več mogoče izposoditi, njegova zgodovina pa
  ostane shranjena.

Poleg glavne fotografije ima lahko predmet še do 8 dodatnih fotografij, ki so
prikazane na njegovi strani.

Zneski so izraženi v valuti, določeni v nastavitvah programa Galette.

### Seznam predmetov

Člani vidijo katalog predmetov, kjer ima vsak vnos gumb za izposojo, rezervacijo
ali vračilo predmeta.

![Katalog, kot ga vidijo člani](images/3.0/catalogue.png)

Osebje vidi preglednico s podrobnejšimi informacijami. S pomočjo gumbov nad
seznamom lahko uporabniki preklapljajo med obema prikazoma.

![Preglednica, kot jo vidi osebje](images/3.0/list.png)

### Stran predmeta

Kliknite na ime predmeta, da odprete njegovo stran: tam najdete lastnosti,
fotografije in koledar zasedenosti. Osebje lahko dostopa tudi do zgodovine
predmeta in statističnih podatkov za zadnjih dvanajst mesecev.

![Stran predmeta, kot jo vidi osebje](images/3.0/object.png)

### Kartica predmeta

Kartico predmeta v formatu PDF lahko natisnete – bodisi iz tabele bodisi s
strani predmeta. QR-koda na njej vodi neposredno na stran predmeta: kartico
pritrdite na predmet, nato pa jo skenirajte, ko želite predmet izposoditi ali
vrniti.

![Natisnjena kartica s QR-kodo](images/3.0/card.png)

## Izposoja

### Izposoja ali rezervacija

Izberite datum začetka in datum vračila – vnesite ju ročno ali izberite v
koledarju. Že zasedenih dni ni mogoče izbrati. Znesek za plačilo se samodejno
posodablja glede na izbrane datume.

![Izposoja predmeta](images/3.0/borrow.png)

* Če je datum začetka današnji dan, se predmet izposodi takoj.
* Če je datum v prihodnosti, je predmet **rezerviran**. Rezervacijo je mogoče
  opraviti tudi takrat, ko je predmet trenutno izposojen ali v vzdrževanju.

Rezervacijo prevzamete na dan začetka s klikom na gumb **Izposodi si zdaj**;
takrat se izvede tudi plačilo. Če rezervacije nihče ne prevzame, predmet po
preteku zadnjega rezerviranega dne ni več blokiran.

Osebje določi člana, ki mu predmet izposoja, in lahko po potrebi spremeni
znesek.

### Moje izposoje

Člani lahko na enem mestu – prek svoje nadzorne plošče ali menija vtičnika –
pregledajo predmete, ki jih imajo trenutno v uporabi, svoje rezervacije ter
predmete, ki so jih že vrnili. Prav tako lahko tam vrnejo predmet ali prekličejo
rezervacijo.

![Izposoje člana](images/3.0/borrowings.png)

Osebje lahko do istega pregleda dostopa za katerega koli člana prek razdelka
**Izposojeni predmeti** na kartici člana.

### Zahtevki

Če mora osebje izposoje odobriti, člani namesto neposredne izposoje oddajo
zahtevek. Izbrani datumi ostanejo rezervirani, dokler osebje zahtevka ne
obravnava (prek razdelka `Zahtevki za odobritev` v meniju vtičnika):

![Zahtevki, ki čakajo na obravnavo](images/3.0/requests.png)

* Sprejeta zahteva postane rezervacija, ki jo član prevzame od prvega dne,
* zavrnjena zahteva sprosti dneve. Razlog, če obstaja, se pošlje članu.

### Zamude izposoje

Predmet je zapadel dan po predvideni vrnitvi. Osebje dobi število zapadlih
predmetov v meniju vtičnikov skupaj s svojim seznamom. Na strani predmeta lahko
izposojevalcu pošljejo obvestilo o zamudi pri vračilu, če so omogočena e-poštna
sporočila.

## E-poštna sporočila

Izposojevalci prejmejo e-poštno sporočilo:

* ko si izposodijo ali rezervirajo predmet,
* ko osebje sprejme ali zavrne njihovo zahtevo,
* dan pred predvideno vračilom,
* dan po njem, če predmeta ne vrnejo, nato enkrat tedensko.

Besedila je mogoče spremeniti v razdelku `Vsebina e-poštnih sporočil` v meniju
`Konfiguracija`. E-poštna sporočila morajo biti omogočena v Galette, člani pa
potrebujejo e-poštni naslov.

Opomniki za vračilo in zamudna obvestila se pošljejo z ukazom, ki se zažene
**enkrat na dan** iz imenika Galette. Na primer, če se cron opravilo izvaja vsak
dan ob 8:00:

```
0 8 * * * cd /var/www/html/galette && php bin/console objectslend:reminders
```

> **Opomba**
> 
> Ker e-poštna sporočila vsebujejo povezavo do objekta, mora biti naslov vašega
> primerka nastavljen v napredni konfiguraciji Galette. V nasprotnem primeru se
> ukaz ustavi z napako.

## Statistika in izvoz

`Statistika posojanja` prikazuje izposoje skozi čas, najpogosteje izposojene
objekte, tiste, ki si jih nihče ni izposodil, zamujene vrnitve ter objekte in
njihovo vrednost za vsako kategorijo.

![Statistika](images/3.0/statistics.png)

* **Izposoje**: gumb na strani s statistiko omogoča izvoz podatkov za izbrano
  obdobje v formatu CSV.
* **Predmeti**: izberite jih v tabeli, nato pa izberite izvoz v formatu CSV ali
  tiskanje seznama.

## Nastavitve

Nastavitve najdete v meniju `Konfiguracija`, pod `Nastavitve vtičnikov` in nato
`Izposoja predmetov`.

![Nastavitve vtičnika](images/3.0/preferences.png)

* **Člani lahko izposojajo**: če je ta možnost onemogočena, predmete izposojajo
  in sprejemajo nazaj le zaposleni.
* **Zaposleni sprejemajo zahtevke**: člani zaprosijo za predmet, zaposleni pa
  zahtevek sprejmejo ali zavrnejo.
* **Pošiljanje e-pošte izposojevalcem**: glejte [E-pošta](#emails).
* **Pogoji in določila**: člani jih morajo sprejeti ob vsaki izposoji predmeta.
  Pustite polje prazno, če ne želite zahtevati potrditve pogojev.
* **Ustvarjanje prispevka**: ob izposoji predmeta, ki ima določeno ceno, se
  znesek zabeleži kot prispevek člana, z izbrano vrsto in besedilom. Vrsta mora
  biti opredeljena kot donacija, ne kot članarina.
* **Največja velikost slike**: pustite vrednost 0, če želite uporabiti privzete
  nastavitve sistema Galette.

## Dovoljenja

Vtičnik dodaja štiri dovoljenja k obstoječim dovoljenjem v sistemu Galette:

| Dovoljenje                                                                          | Privzeto dodeljeno |
| ----------------------------------------------------------------------------------- | ------------------ |
| Ustvarjanje, urejanje in tiskanje predmetov                                         | zaposleni          |
| Izposoja predmetov članom, sprejemanje predmetov nazaj in pregled zgodovine izposoj | zaposleni          |
| Upravljanje kategorij predmetov in lokacij hrambe                                   | zaposleni          |
| Odstranjevanje predmetov, kategorij in lokacij hrambe                               | administratorji    |

Na tej strani izraz »zaposleni« označuje vsakogar, ki ima ustrezno dovoljenje.
Nastavitve so na voljo le administratorjem.

## Za razvijalce

Drugi vtičniki se lahko odzovejo, ko je predmet zahtevan, rezerviran, izposojen
ali vrnjen. Glejte [dogodke v datoteki
README](https://github.com/galette-plugins/plugin-objectslend#events).

## Nadgradnja na različico 3.0

Podatki o predmetih, izposojah in fotografijah se ohranijo, vendar se nekateri
podatki pretvorijo, drugi pa odstranijo.

> **Opozorilo**
> 
> **Pred nadgradnjo varnostno kopirajte svojo zbirko podatkov**: brez varnostne
> kopije se ne boste mogli vrniti na prejšnjo različico.

### Pred nadgradnjo

* Nadgradite sistem Galette na različico 1.4.
* Preverite, ali ima sistem Galette pravice za pisanje v mapo s fotografijami:
  fotografije, ki so bile shranjene le v zbirki podatkov, se med nadgradnjo
  prenesejo v to mapo. Če postopek ne uspe, fotografije ostanejo v zbirki
  podatkov in nadgradnjo lahko ponovite.

### Statusi so ukinjeni

Statusi so združevali različne pojme, kot so lokacije hrambe, vrste izposoje in
popravila. Pretvorjeni so:

| Pred                                                    | Po                                                                                                     |
| ------------------------------------------------------- | ------------------------------------------------------------------------------------------------------ |
| Uporabljenih je več statusov »na zalogi«                | Lokacije shranjevanja; vsak predmet se postavi tja, kjer je bil nazadnje                               |
| Uporabljen je en sam status »na zalogi«                 | Nič: ni lokacije, ki bi jo bilo mogoče izbrati                                                         |
| Predmet je zunaj, pri članu                             | Še vedno si ga je izposodil ta član                                                                    |
| Predmet je zunaj, brez člana (popravilo, izgubljen ...) | Predmet je v vzdrževanju                                                                               |
| Trajanje izposoje za določen status                     | Število dni izposoje za kategorijo (če so bili njeni predmeti vedno izposojeni za enako dolgo obdobje) |
| Statusi, ki niso bili nikoli uporabljeni                | Odstranjeno                                                                                            |

### Kaj je odstranjeno

* Vrstice zgodovine brez člana: beležili so premike delnic, ne izposoj.
* Nastavitve prikaza: seznami in strani prikazujejo izpolnjena polja.
* Velikost sličic, ki je zdaj popravljena.
* Pogoji uporabe, zapisani v vtičniku: člani nimajo ničesar za sprejeti, dokler
  v nastavitvah ne napišete svojih.

### Cene na dan

Cena na dan se je zaračunavala samo enkrat, ne glede na trajanje. Zdaj se
zaračunava **za vsak dan**: preverite ceno svojih predmetov.

### Po nadgradnji

1. Preverite predmete v vzdrževanju: ponovno jih naredite na voljo ali
   neaktivne.
2. Preverite lokacije shranjevanja in dneve izposoje kategorij.
3. Če jih potrebujete, napišite svoje pogoje uporabe.
4. Preverite, kdo ima nova [dovoljenja](#permissions).
5. E-poštna sporočila izposojevalcem so omogočena: preverite njihova sporočila
   SMS in dodajte [dnevni ukaz](#emails) ali jih onemogočite v nastavitvah.
