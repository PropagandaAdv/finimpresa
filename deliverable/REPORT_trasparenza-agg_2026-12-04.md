# Finimpresa – aggiornamento Trasparenza (indicazioni del 04/12/2026) – eseguito il 07/12/2026

Sito verificato con `wp_get_site_info`: https://finimpresa.propagandaadv.com/ (staging).

## 0. Da sapere
- **Backup automatico non disponibile** (strumento assente). Copia di sicurezza della pagina: **ID 277** (bozza «Trasparenza (backup prima di aggiornamento 07-12)»). Ogni modifica ha un annullamento valido fino al 10/12.
- **Nella pagina Trasparenza (ID 257) il vecchio blocco è nascosto, non eliminato**: gli strumenti non permettono di modificare il widget HTML né di cancellarlo, e il token di annullamento era scaduto. Contiene ancora, in modo invisibile ai visitatori, il vecchio link al contratto precedente e i segnaposto. Va cancellato dall'editor Elementor (contenitore ID `c8547043`, il primo dei due blocchi HTML in fondo alla pagina). Finché non è cancellato, «il file vecchio non va linkato da nessuna parte» è vero solo per i visitatori.
- Provato a rifare la pagina da zero con indirizzo corretto: non fattibile (lo slug viene copiato dal modello e non è modificabile da qui). Le pagine di prova 279 e 282 sono nel cestino.
- Yoast non installato: dati strutturati (Organizzazione) e SEO non applicabili.

## 1. Modifiche
**Trasparenza** (`/trasparenza/`, pubblicata):
- In cima, in «Documentazione», frase di raccordo «Le informazioni sulla trasparenza delle condizioni e dei rapporti con la clientela sono contenute nel Foglio Informativo.» e **Foglio Informativo (Rev. 16 del 27/11/2026)** in evidenza come documento principale.
- **Contratto di mediazione creditizia (bozza)**: ora `FINIMPRESA-contratto-mediazione-1.pdf` (ID 276), Rev. 16 del 27/11/2026 (come nel documento), PDF 614 KB.
- **Informativa privacy per i clienti**: invariata.
- **Principali Norme di Trasparenza / Allegato B**: segnaposto **rimosso** (inferenza, vedi sezione 5).
- **Tassi soglia**: segnaposto sostituito con `cs-rilevazione-trim-antiusura-30.09.2026.pdf` (ID 273), PDF 184 KB; mantenuto il link alla pagina TEGM della Banca d'Italia; commento interno nel codice «AGGIORNARE OGNI TRIMESTRE».
- **ABF**: testo invariato (punti 4.8 e 10.3 e link ABF); aggiunte le due guide (ID 274 «ABF in parole semplici», PDF 1,5 MB; ID 275 «Guida all'utilizzo del Portale ABF», PDF 5,5 MB). Sezione raggiungibile con l'ancora `#abf`.
- **Capitale sociale**: nel blocco «Chi siamo» il segnaposto è diventato **€ 51.000 i.v.**
- Tutte le card: titolo, revisione/data se nel file, formato e peso, apertura in nuova scheda.

**Reclami** (`/reclami/`): aggiunta una riga di raccordo con il link all'ancora `/trasparenza/#abf` (guide ABF).

**Footer, Accesso al credito, Contatti**: link verificati e funzionanti (footer su 5 pagine).

**Capitale sociale € 51.000 ovunque**: il footer (blocco «Dati societari», Theme Builder) riportava già «€ 51.000 i.v.» (verificato su Home, Chi siamo, Contatti, Accesso al credito, Reclami, Trasparenza). Nessuna modifica necessaria nel footer; la privacy policy del sito non riporta il capitale sociale; Chi siamo e Contatti non lo citano nel corpo; Yoast assente.

**Media Library** (titolo, alt e descrizione compilati per ID 273, 274, 275, 276).

## 2. Dati letti nei nuovi documenti
| Documento | Dati |
|---|---|
| Contratto aggiornato | Rev. n. 16 del 27/11/2026 (invariata); capitale sociale **€ 51.000,00 i.v.** (prima 100.000); date di stampa «Modena 3/12/2026» |
| Tassi soglia | Comunicato stampa Banca d'Italia, Roma, **30 settembre 2026**: TEGM rilevati nel **secondo trimestre 2026**, tassi soglia **validi per il quarto trimestre 2026**. Il documento non riporta date di inizio/fine: non dedotte |
| ABF in parole semplici | Titolo «ABF IN PAROLE SEMPLICI», 16 pagine. Nessuna edizione nel testo (metadati: 26/02/2026) |
| Guida all'utilizzo del Portale ABF | Titolo «GUIDA ALL'UTILIZZO DEL PORTALE ABF», 31 pagine. Nessuna edizione nel testo (metadati: 24/02/2026) |
**Attenzione al titolo scelto per i tassi soglia**: invece di «rilevazione al 30/09/2026» ho usato «validi per il quarto trimestre 2026» perché è ciò che scrive il documento; la data 30/09 compare come data del comunicato.

## 3. Punti ancora aperti da girare alla cliente
- Nel nuovo contratto **restano `www.finimpresa.in`** (intestazione e firme) **e i campi stampati con `€ -`, `0,00`, `% 0,00`, `0`**.
- **Date automatiche**: contratto «Modena 3/12/2026»; Foglio Informativo «Modena lì 1/12/2026»; privacy clienti «Modena 02/12/2026».
- **Lettere i) e l) dell'informativa privacy clienti** (pixel, CMP, IA, «Provvedimento n. 284», «D.lgs. 179/2026»): da far verificare al consulente privacy.
- **Whistleblowing**: pagina ancora in bozza con segnaposto; il link nel footer resta commentato finché non sarà pubblicata.
- **Bollino OAM** (immagine e link) e capitale sociale ora coerente tra Foglio, footer e contratto.
- **Reclami**: segnaposto «tempi di risposta» ancora aperto.
- Aggiornare ogni trimestre il PDF dei tassi soglia.

## 4. Media Library: duplicati e file non più usati
- Nessun duplicato vero tra i 4 nuovi file (ID 273–276). I suffissi `-1` e `-2` derivano dai nomi originali.
- **File non più usati (non cancellati)**: `FINIMPRESA-contratto-mediazione.pdf` (ID 269, contratto precedente, capitale sociale 100.000) – ancora presente nel blocco nascosto della pagina finché non si elimina quel blocco.
- ID 267 (Foglio Informativo) e 268 (privacy clienti) sono in uso.
- Bozze di backup da eliminare dopo l'approvazione: 251, 253, 255 (02/12) e 277 (07/12, contiene ancora il link al contratto precedente).

## 5. Scelte mie (inferenze da validare)
- **Rimozione del segnaposto «Principali Norme di Trasparenza» / Allegato B**: dedotta dall'indicazione «la trasparenza è data dal foglio informativo». Il contratto però cita ancora l'Allegato B; da confermare con la cliente.
- Frase di raccordo sul Foglio Informativo: scritta da me, da approvare (è quella suggerita nella richiesta).
- Frase di raccordo in Reclami («Per saperne di più sull'ABF, le guide dell'Arbitro sono disponibili nella sezione Controversie e ABF della pagina Trasparenza») e «Guide dell'ABF:» nella sezione ABF.
- Titolo della card tassi soglia e riferimento al comunicato (testo ripreso dal documento).
- Etichetta del contratto: «(bozza)» mantenuta; data/revisione ripresa dal PDF.
- Guide ABF senza revisione né data in card perché non riportate nei file.
- Pesi indicati: 211 KB, 614 KB, 558 KB, 184 KB, 1,5 MB, 5,5 MB.

## 6. Verifica
Desktop, tablet e mobile: nessun errore in console, nessuno scroll orizzontale. I 6 PDF linkati rispondono 200 `application/pdf` e hanno lo stesso hash dei file del cliente. Nessun link visibile al vecchio contratto.
