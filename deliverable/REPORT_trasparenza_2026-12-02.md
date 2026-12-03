# Finimpresa – report Trasparenza, Reclami, Whistleblowing (02/12/2026)

Sito: https://finimpresa.propagandaadv.com/ (verificato con `wp_get_site_info`: è lo staging).

## Da sapere subito
- **Backup completo non possibile** (SiteVault non attivo). Copie di sicurezza in bozza: Accesso al credito ID 251, Contatti ID 253, Footer ID 255; ogni modifica ha un annullamento valido 72 ore. Fai uno snapshot dall'hosting.
- **PDF caricati dal cliente il 03/12/2026** in libreria con i nomi `FINIMPRESA-foglio-infomativo.pdf`, `FINIMPRESA-contratto-mediazione.pdf`, `FINIMPRESA-privacy.pdf` (gli strumenti non permettevano di caricare file di quel peso). I pulsanti «Scarica PDF» di Trasparenza puntano a questi file; verificati: 200, `application/pdf`, contenuto identico agli originali (hash). Titolo e descrizione in libreria da compilare.
- **Yoast non è installato**: title e meta description non impostabili (ho compilato l'estratto delle pagine); esclusione dei PDF dalla sitemap non applicabile.

## 1. Ricognizione
Dettaglio in `assets/finimpresa/trasparenza/ricognizione.md`. In sintesi, il sito attuale ha solo: `Trasparenza.zip` (2017: contratto, contratto Leasing, privacy), gli indirizzi `reclami@` e `whistleblowing@` in Contatti, un link «ABF» e un link «TEGM» in Mediazione creditizia. **Non ci sono** Principali Norme di Trasparenza, procedura reclami, informativa whistleblowing, tabelle tassi soglia, link OAM.

## 2. Pagine create
| Pagina | URL | Stato |
|---|---|---|
| Trasparenza (ID 257) | /trasparenza/ | **Pubblicata** (con segnaposto e PDF da caricare) |
| Reclami (ID 259) | /reclami/ | **Pubblicata** (un segnaposto) |
| Whistleblowing (ID 261) | /whistleblowing/ | **In bozza** (struttura con segnaposto; anteprima solo da bacheca) |

Collegamenti: footer (riga sotto il copyright: Trasparenza, Reclami); Accesso al credito (blocco «Trasparenza e documentazione» in fondo); Contatti (link «Come presentare un reclamo» sotto la sede legale). Nessuna voce nel menu principale.
- **Footer**: i link sono in una riga sotto il copyright (vicino ai social), non accanto a Privacy e Cookie: gli elementi del footer non si possono modificare da qui. Il link **Whistleblowing è presente come commento HTML**, da attivare quando la pagina sarà pubblicata (altrimenti sarebbe un 404). Per spostarli accanto a Privacy e Cookie serve l'editor.
- **Bollino OAM**: segnaposto nascosto in Trasparenza e nel footer (commento HTML con le istruzioni).
- **Documenti**: `/wp-content/uploads/2026/12/FINIMPRESA-foglio-infomativo.pdf` (211 KB), `.../FINIMPRESA-contratto-mediazione.pdf` (604 KB), `.../FINIMPRESA-privacy.pdf` (558 KB). Contenuto invariato. Non rinominati come da prompt (nomi scelti dal cliente al caricamento; il refuso «infomativo» è nel nome del file originale).

## 3. Testi di raccordo scritti da me (da approvare)
- Trasparenza, intro: «In questa pagina trovi la documentazione che Finimpresa mette a disposizione dei clienti, i riferimenti per consultare i tassi soglia e le informazioni su reclami e controversie.»
- Reclami, intro: «Se vuoi presentare un reclamo, scrivici all'indirizzo indicato qui sotto.»
- Titoli e etichette: «Chi siamo», «Documentazione», «Tassi soglia (usura)», «Controversie e Arbitro Bancario Finanziario (ABF)», «Come presentare un reclamo», «Altri recapiti», «Scarica PDF», «Vai a Trasparenza».
- Blocco in Accesso al credito: «Foglio informativo, contratto di mediazione creditizia e informazioni su reclami e controversie sono raccolti in una pagina dedicata.»
- Estratti delle tre pagine (descrizione di ripiego per i motori di ricerca).
Testi normativi riportati alla lettera: clausole 4.8, 10.3 e 10.4 del contratto (compreso il doppio «il cliente il cliente» del 4.8), voci del sito attuale su ABF e TEGM.

## 4. Segnaposto aperti
- **Capitale sociale** (Trasparenza): 51.000 € (Foglio Informativo, sito attuale, footer) o 100.000 € (Contratto).
- **Principali Norme di Trasparenza** (Allegato B): testo o PDF.
- **Tabella tassi soglia** del trimestre in vigore (PDF).
- **Reclami**: tempi di risposta e passi successivi.
- **Whistleblowing** (bozza): chi può segnalare, cosa, procedura e conferma del canale `whistleblowing@finimpresa.it`, tutela del segnalante, condizioni per il canale ANAC.
- **Bollino OAM** (immagine e link) e, se esiste, link all'elenco OAM per la verifica (il sito OAM non risponde a controlli automatici).

## 5. Incongruenze da girare al cliente (pronte da incollare)
1. Capitale sociale: € 51.000 i.v. nel Foglio Informativo e nel footer (anche sul sito attuale), € 100.000,00 i.v. nel Contratto.
2. Nel Contratto il sito è scritto `www.finimpresa.in` (intestazione e firme) invece di `.it`.
3. Nei PDF stampati da Excel i campi da compilare mostrano `0`, `€ -`, `0,00`, `% 0,00` invece di spazi vuoti (Contratto, compensi, firme, consenso privacy). Per una bozza pubblica serve una versione con i campi vuoti.
4. Date automatiche: «Modena lì 1/12/2026» (Foglio Informativo) e «Modena 02/12/2026» (privacy) non coincidono con la Rev. 16 del 27/11/2026.
5. Informativa privacy clienti, lettere i) e l): cookie, pixel, CMP, marketing «per Suo conto», uso dell'IA e riferimenti a «Provvedimento n. 284 del 17 aprile 2026» e «D.lgs. 179/2026». Non verificati: farli controllare dal consulente privacy.
6. Foglio Informativo: l'«Analisi del Fabbisogno Economico Finanziario» è descritta solo in relazione al Leasing.
7. Contratto 4.8: «Il cliente il cliente non può rivolgersi…» (parole ripetute).
8. Il Contratto cita come allegati il «Foglio Informativo Analitico» (A) e le «Principali Norme di Trasparenza» (B), che non sono stati forniti. Il Foglio fornito si intitola «Foglio Informativo».
9. Privacy clienti: il consenso rimanda a «lettera b) dei punti da 1) a 4)» e «punto 5)», ma l'elenco b) non è numerato; il testo parla di «la Società» dove il cliente può essere una persona.
10. Indirizzo: in tutti i PDF «Via Malavolti 27» (nel sito nuovo e nelle altre comunicazioni «Via Fernando Malavolti 27»).
11. Foglio Informativo: cita l'«Albo tenuto dalla Banca d'Italia» e l'UIC (soppresso dal 2008) mentre l'iscrizione indicata è all'Elenco OAM n. M306: da far verificare.
12. Il Foglio Informativo ha il campo «A) Compenso di mediazione dovuto dal Cliente» senza importo.
13. Il sito attuale pubblica anche un contratto «Leasing» (Trasparenza.zip, 2017) senza versione Rev. 16: va ripubblicato, aggiornato o eliminato?
Il footer dello staging non è stato modificato (capitale sociale 51.000 € invariato).

## 6. Promemoria per il cliente
- Aggiornare ogni trimestre la tabella dei tassi soglia (PDF in Trasparenza).
- Inviare il bollino OAM (immagine e link).
- Inviare i PDF con i campi vuoti.
- Fornire Principali Norme di Trasparenza, procedura reclami e informativa whistleblowing.

## 7. Altre scelte mie (inferenze da validare)
- Pagine costruite come blocco HTML/CSS (colori e font del sito) dentro la struttura delle pagine interne: gli elementi atomici di Elementor 4 non accettano nuovi figli dagli strumenti. Il testo si modifica dal widget HTML.
- Dati identificativi in Trasparenza «Via Malavolti 27» (come nei documenti), PEC `finimpresa@cert.cna.it` (contratto e footer), indirizzo postale e PEC anche in Reclami come «Altri recapiti» (nei documenti non sono indicati espressamente per i reclami).
- Link TEGM: pagina ufficiale della Banca d'Italia (verificata) al posto di quella dei comunicati stampa del sito attuale.
- Reclami: nessun form, solo `mailto:` (miglioria possibile: modulo online). Nessun modulo di reclamo scaricabile trovato.
- Whistleblowing: il canale è un'email, quindi nessun pulsante «Effettua una segnalazione» verso una piattaforma.
- Pagine 251, 253 e 255 sono bozze di backup: da eliminare dopo l'approvazione. Le pagine nuove contengono una sezione nascosta con due paragrafi vuoti (ereditata dalla pagina modello): da rimuovere dall'editor.
- Verifica eseguita su desktop, tablet e mobile: nessun errore in console, nessuno scroll orizzontale, link interni 200 (tranne i 3 PDF non ancora caricati).
