(function () {
  function stripHtml(val) {
    if (!val) return "";
    return String(val)
      .replace(/<br\s*\/?>/gi, " ")
      .replace(/<\/p>\s*<p>/gi, " ")
      .replace(/<[^>]+>/g, "")
      .replace(/&nbsp;/g, " ")
      .replace(/&amp;/g, "&")
      .replace(/&quot;/g, '"')
      .replace(/&#039;/g, "'")
      .replace(/\s+/g, " ")
      .trim();
  }

  function firstFileUrl(arr) {
    if (!Array.isArray(arr) || arr.length === 0) return null;
    const item = arr[0];
    if (!item || typeof item !== "object") return null;
    return (item.image && item.image.url) || item.url || null;
  }

  function firstFileName(arr) {
    if (!Array.isArray(arr) || arr.length === 0) return "";
    const item = arr[0];
    if (!item) return "";
    return typeof item === "object" ? (item.filename || item.text || "") : String(item);
  }

  function firstPageTitle(arr) {
    if (!arr) return "";
    if (typeof arr === "string") return arr.replace("|", " · ");
    if (!Array.isArray(arr) || arr.length === 0) return "";
    const item = arr[0];
    if (!item) return "";
    return typeof item === "object" ? (item.text || item.id || "") : String(item);
  }

  function toBool(val, fallback) {
    if (val === undefined || val === null || val === "") return !!fallback;
    if (typeof val === "boolean") return val;
    return String(val).toLowerCase() === "true" || val === 1 || val === "1";
  }

  function weightLabel(w) {
    if (w === "bold") return "Bold";
    if (w === "medium") return "Medium";
    if (w === "regular") return "Regular";
    return w || "";
  }

  panel.plugin("grido/block-previews", {
    blocks: {
      "custom-hero": {
        computed: {
          imgUrl() { return firstFileUrl(this.content.image); },
          imgName() { return firstFileName(this.content.image); },
          meta() {
            const parts = [];
            if (this.content.height) parts.push(`${this.content.height}px`);
            else if (this.content.ratio) parts.push(this.content.ratio);
            if (this.content.fit) parts.push(this.content.fit);
            return parts.join(" · ") || "Hero full-width";
          }
        },
        template: `
          <div class="gp-block gp-hero" @click="open">
            <div class="gp-head">
              <span class="gp-badge gp-badge--green">HERO</span>
              <span class="gp-meta">{{ meta }}</span>
            </div>
            <div class="gp-media-box gp-media-box--hero">
              <img v-if="imgUrl" :src="imgUrl" alt="" />
              <div v-else class="gp-placeholder">Immagine Hero (riquadro grigio)</div>
              <span class="gp-hero-logo-tag">GRIDO</span>
            </div>
            <div v-if="imgName" class="gp-foot">{{ imgName }}</div>
          </div>
        `
      },

      "custom-image": {
        computed: {
          imgUrl() { return firstFileUrl(this.content.image); },
          imgName() { return firstFileName(this.content.image); },
          barText() { return this.content.bottombartext || ""; },
          barPos() { return this.content.bottombar && this.content.bottombar !== "none" ? this.content.bottombar : ""; },
          meta() {
            const parts = [];
            if (this.content.height) parts.push(`${this.content.height}px`);
            else if (this.content.ratio) parts.push(this.content.ratio);
            if (this.content.fit) parts.push(this.content.fit);
            if (this.content.cropposition && this.content.cropposition !== "center") parts.push(this.content.cropposition);
            return parts.join(" · ");
          }
        },
        template: `
          <div class="gp-block gp-image" @click="open">
            <div class="gp-head">
              <span class="gp-badge">IMMAGINE</span>
              <span v-if="meta" class="gp-meta">{{ meta }}</span>
            </div>
            <div class="gp-media-box">
              <img v-if="imgUrl" :src="imgUrl" alt="" />
              <div v-else class="gp-placeholder">Nessuna immagine selezionata</div>
              <div v-if="barPos" class="gp-img-bar" :class="'gp-img-bar--' + barPos">
                {{ barText || 'Barra bianca inferiore' }}
              </div>
            </div>
            <div v-if="imgName" class="gp-foot">{{ imgName }}</div>
          </div>
        `
      },

      "custom-text": {
        computed: {
          plainText() { return stripHtml(this.content.text); },
          titleText() { return this.content.title || ""; },
          boxStyle() { return this.content.boxstyle || "none"; },
          isBox() { return this.boxStyle !== "none"; },
          showArrow() { return toBool(this.content.showarrow, false); },
          linkName() { return firstPageTitle(this.content.linkpage); },
          sizePx() { return this.content.size || "16"; },
          weight() { return this.content.weight || "regular"; },
          meta() {
            const parts = [`${this.sizePx}px`, weightLabel(this.weight)];
            if (this.linkName) parts.push(`→ ${this.linkName}`);
            return parts.join(" · ");
          }
        },
        template: `
          <div class="gp-block gp-text" @click="open">
            <div class="gp-head">
              <span class="gp-badge" :class="{ 'gp-badge--green': isBox }">
                {{ isBox ? 'PULSANTE CTA' : 'TESTO' }}
              </span>
              <span class="gp-meta">{{ meta }}</span>
            </div>
            <div v-if="isBox" class="gp-cta-bar" :class="'gp-cta-bar--' + boxStyle">
              <span class="gp-cta-label">{{ plainText || 'Testo pulsante...' }}</span>
              <span v-if="showArrow" class="gp-cta-arrow">→</span>
            </div>
            <div v-else class="gp-text-body">
              <div v-if="titleText" class="gp-text-title">{{ titleText }}</div>
              <div class="gp-text-copy" :class="'gp-w-' + weight">
                {{ plainText || 'Casella di testo vuota...' }}
              </div>
            </div>
          </div>
        `
      },

      "custom-double-text": {
        computed: {
          linkedProduct() { return firstPageTitle(this.content.linkedproduct); },
          t1() { return stripHtml(this.content.text1); },
          t2() { return stripHtml(this.content.text2); },
          meta() {
            const s1 = this.content.size1 || "24";
            const s2 = this.content.size2 || "16";
            return `${s1}px + ${s2}px`;
          }
        },
        template: `
          <div class="gp-block gp-double-text" @click="open">
            <div class="gp-head">
              <span class="gp-badge">DOPPIO TESTO</span>
              <span v-if="linkedProduct" class="gp-badge gp-badge--green">Prodotto: {{ linkedProduct }}</span>
              <span class="gp-meta">{{ meta }}</span>
            </div>
            <div class="gp-dt-line1">{{ linkedProduct ? linkedProduct + ' (auto dal prodotto)' : (t1 || 'Testo 1 vuoto...') }}</div>
            <div class="gp-dt-line2">{{ linkedProduct ? 'Prezzo automatico dal prodotto' : (t2 || 'Testo 2 vuoto...') }}</div>
          </div>
        `
      },

      "custom-heading": {
        computed: {
          lvl() { return (this.content.level || "h2").toUpperCase(); },
          txt() { return this.content.text || "Titolo vuoto..."; }
        },
        template: `
          <div class="gp-block" @click="open">
            <div class="gp-head">
              <span class="gp-badge">TITOLO {{ lvl }}</span>
              <span class="gp-meta">{{ content.size || '' }} {{ content.weight || '' }}</span>
            </div>
            <div class="gp-text-title">{{ txt }}</div>
          </div>
        `
      },

      "custom-circle-letter": {
        computed: {
          letter() { return (this.content.letter || "S").toUpperCase(); },
          title() { return this.content.title || ""; },
          text() { return stripHtml(this.content.text); }
        },
        template: `
          <div class="gp-block gp-circle" @click="open">
            <div class="gp-circle-row">
              <div class="gp-circle-dot">{{ letter }}</div>
              <div class="gp-circle-info">
                <div class="gp-circle-title">{{ title || 'Livello ' + letter }}</div>
                <div class="gp-circle-desc">{{ text || 'Descrizione livello...' }}</div>
              </div>
            </div>
          </div>
        `
      },

      "custom-collective-members": {
        computed: {
          label() { return this.content.label || "COLLETTIVO"; },
          names() {
            const list = Array.isArray(this.content.members) ? this.content.members : [];
            return list.map(m => m.name).filter(Boolean).join(", ");
          },
          count() {
            return Array.isArray(this.content.members) ? this.content.members.length : 0;
          }
        },
        template: `
          <div class="gp-block" @click="open">
            <div class="gp-head">
              <span class="gp-badge gp-badge--green">{{ label }}</span>
              <span class="gp-meta">{{ count }} membri · {{ content.size || '84' }}px</span>
            </div>
            <div class="gp-text-title">{{ names || 'Nessun membro inserito' }}</div>
          </div>
        `
      },

      "custom-corri-events": {
        computed: {
          isFull() { return this.content.layoutmode === "full-rows"; },
          meta() {
            const parts = [];
            parts.push(this.content.limit ? `Max ${this.content.limit}` : "Tutti gli eventi");
            if (toBool(this.content.showpast, false)) parts.push("+ passati");
            return parts.join(" · ");
          }
        },
        template: `
          <div class="gp-block gp-collection" @click="open">
            <div class="gp-head">
              <span class="gp-badge gp-badge--green">EVENTI CORRI</span>
              <span class="gp-meta">{{ meta }}</span>
            </div>
            <div class="gp-collection-desc">
              {{ isFull ? 'Lista automatica completa: Card (1/3) + Scheda dettagli (2/3) da Site → Corri' : 'Card immagine evento dalla collection Site → Corri' }}
            </div>
          </div>
        `
      },

      "custom-corri-details": {
        computed: {
          title() { return this.content.titletext || "Scheda Evento Corri"; },
          date() { return this.content.datetext || ""; },
          group() { return this.content.groupsizetext || ""; },
          time() { return this.content.timetext || ""; },
          loc() { return this.content.locationtext || ""; },
          desc() { return stripHtml(this.content.descriptiontext); },
          btn() { return this.content.buttontext || ""; }
        },
        template: `
          <div class="gp-block" @click="open">
            <div class="gp-head">
              <span class="gp-badge">SCHEDA EVENTO CORRI</span>
              <span class="gp-meta">{{ [date, time, loc].filter(Boolean).join(' · ') }}</span>
            </div>
            <div class="gp-text-title">{{ title }}</div>
            <div v-if="group" class="gp-meta" style="margin-bottom:4px;">{{ group }}</div>
            <div v-if="desc" class="gp-text-copy">{{ desc }}</div>
            <div v-if="btn" class="gp-cta-bar gp-cta-bar--green-black" style="margin-top:8px;">
              <span class="gp-cta-label">{{ btn }}</span>
              <span class="gp-cta-arrow">→</span>
            </div>
          </div>
        `
      },

      "custom-risma-events": {
        computed: {
          linked() { return firstPageTitle(this.content.linkedevent); },
          showPast() { return toBool(this.content.showpast, false); }
        },
        template: `
          <div class="gp-block gp-collection" @click="open">
            <div class="gp-head">
              <span class="gp-badge gp-badge--green">CARD EVENTI RISMA</span>
              <span v-if="showPast" class="gp-meta">+ passati</span>
            </div>
            <div class="gp-collection-desc">
              {{ linked ? 'Collegato a: ' + linked : 'Sincronizzato automaticamente con Scheda Evento Risma' }}
            </div>
          </div>
        `
      },

      "custom-risma-details": {
        computed: {
          linked() { return firstPageTitle(this.content.linkedevent); },
          title() { return this.content.titletext || this.linked || "Scheda Evento Risma"; },
          date() { return this.content.datetext || ""; },
          time() { return this.content.timetext || ""; },
          type() { return this.content.eventtypetext || this.content.locationtext || ""; },
          desc() { return stripHtml(this.content.descriptiontext); },
          btn() { return this.content.buttontext || ""; }
        },
        template: `
          <div class="gp-block" @click="open">
            <div class="gp-head">
              <span class="gp-badge">SCHEDA EVENTO RISMA</span>
              <span v-if="linked" class="gp-badge gp-badge--green">{{ linked }}</span>
            </div>
            <div class="gp-text-title">{{ title }}</div>
            <div class="gp-meta" style="margin-bottom:4px;">{{ [date, time, type].filter(Boolean).join(' · ') }}</div>
            <div v-if="desc" class="gp-text-copy">{{ desc }}</div>
            <div v-if="btn" class="gp-cta-bar gp-cta-bar--green-black" style="margin-top:8px;">
              <span class="gp-cta-label">{{ btn }}</span>
              <span class="gp-cta-arrow">→</span>
            </div>
          </div>
        `
      },

      "custom-negozio-products": {
        computed: {
          bgUrl() { return firstFileUrl(this.content.backgroundimage); },
          cardUrl() { return firstFileUrl(this.content.cardimage); },
          productName() { return firstPageTitle(this.content.cardproduct); },
          showCard() { return toBool(this.content.showcard, true); },
          topTitle() { return stripHtml(this.content.toptitle); },
          prodTitle() { return stripHtml(this.content.producttitle); },
          height() { return this.content.cardheight || "710"; }
        },
        template: `
          <div class="gp-block gp-negozio" @click="open">
            <div class="gp-head">
              <span class="gp-badge gp-badge--green">PRODOTTI NEGOZIO</span>
              <span v-if="productName" class="gp-badge">{{ productName }}</span>
              <span class="gp-meta">{{ height }}px</span>
            </div>
            <div class="gp-negozio-stage">
              <img v-if="bgUrl" :src="bgUrl" class="gp-negozio-bg" alt="" />
              <div v-else class="gp-placeholder">Sfondo grigio</div>
              <div v-if="showCard" class="gp-negozio-card">
                <img v-if="cardUrl" :src="cardUrl" alt="" />
                <span v-else>CARD</span>
              </div>
              <div v-if="topTitle || prodTitle" class="gp-negozio-overlay">
                <div v-if="topTitle">{{ topTitle }}</div>
                <div v-if="prodTitle">{{ prodTitle }}</div>
              </div>
            </div>
          </div>
        `
      },

      "custom-negozio-cards": {
        template: `
          <div class="gp-block gp-collection" @click="open">
            <div class="gp-head">
              <span class="gp-badge gp-badge--green">CARD NEGOZIO</span>
              <span class="gp-meta">{{ content.limit ? 'Max ' + content.limit : 'Tutti i prodotti' }}</span>
            </div>
            <div class="gp-collection-desc">Griglia card prodotti dalla collection Negozio</div>
          </div>
        `
      },

      "custom-product-purchase": {
        computed: {
          linked() { return firstPageTitle(this.content.productpage); }
        },
        template: `
          <div class="gp-block gp-purchase" @click="open">
            <div class="gp-head">
              <span class="gp-badge gp-badge--green">SCHEDA ACQUISTO PRODOTTO</span>
              <span class="gp-meta">{{ linked || 'Dati automatici da tab "Dettagli prodotto"' }}</span>
            </div>
            <div class="gp-purchase-wire">
              <div class="gp-pw-col">
                <div class="gp-pw-line gp-pw-line--lg">Grido collection</div>
                <div class="gp-pw-line">Titolo · Prezzo</div>
                <div class="gp-pw-thumbs"><span></span><span></span><span></span></div>
              </div>
              <div class="gp-pw-img">IMMAGINE</div>
              <div class="gp-pw-col">
                <div class="gp-pw-line">Taglie S · M · L</div>
                <div class="gp-pw-line">Quantità − 1 +</div>
                <div class="gp-pw-buy">ACQUISTA →</div>
              </div>
            </div>
          </div>
        `
      },

      "custom-libreria-risma": {
        computed: {
          showTitles() { return toBool(this.content.showtitles, true); },
          meta() {
            const parts = [this.content.limit ? `Max ${this.content.limit} libri` : "Tutto l'archivio"];
            parts.push(this.showTitles ? "Titoli + Prezzi" : "Solo copertine");
            return parts.join(" · ");
          }
        },
        template: `
          <div class="gp-block gp-collection" @click="open">
            <div class="gp-head">
              <span class="gp-badge gp-badge--green">LIBRERIA RISMA</span>
              <span class="gp-meta">{{ meta }}</span>
            </div>
            <div class="gp-mini-grid gp-mini-grid--books">
              <span></span><span></span><span></span>
            </div>
          </div>
        `
      },

      "custom-prodotti-risma": {
        computed: {
          meta() {
            return this.content.limit ? `Max ${this.content.limit} prodotti` : "Tutti i prodotti Risma";
          }
        },
        template: `
          <div class="gp-block gp-collection" @click="open">
            <div class="gp-head">
              <span class="gp-badge gp-badge--green">PRODOTTI RISMA</span>
              <span class="gp-meta">{{ meta }}</span>
            </div>
            <div class="gp-mini-grid gp-mini-grid--prods">
              <span></span><span></span><span></span>
            </div>
          </div>
        `
      },

      "custom-button": {
        template: `
          <div class="gp-block" @click="open">
            <div class="gp-head">
              <span class="gp-badge gp-badge--green">PULSANTE</span>
              <span class="gp-meta">{{ content.url || '' }}</span>
            </div>
            <div class="gp-cta-bar gp-cta-bar--green-black">
              <span class="gp-cta-label">{{ content.label || 'Pulsante' }}</span>
            </div>
          </div>
        `
      },

      "custom-spacer": {
        computed: {
          px() {
            if (this.content.size === "sm") return "24px";
            if (this.content.size === "lg") return "96px";
            return "48px";
          }
        },
        template: `
          <div class="gp-block gp-spacer" @click="open">
            <span class="gp-badge">SPAZIATORE · {{ px }}</span>
          </div>
        `
      }
    }
  });
})();
