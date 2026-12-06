class TagsInput {
  constructor(element, options = {}) {
    this.element = typeof element === 'string' ? document.querySelector(element) : element;
    if (!this.element) return;

    this.options = {
      tagClass: () => 'badge badge-info',
      focusClass: 'focus',
      itemValue: (item) => (item ? item.toString() : item),
      itemText: function(item) { return this.itemValue(item); },
      freeInput: true,
      addOnBlur: true,
      maxTags: undefined,
      maxChars: undefined,
      confirmKeys:[13, 44], // Enter (13) y Coma (44)
      delimiter: ',',
      trimValue: false,
      allowDuplicates: false,
      ...options
    };

    this.itemsArray = [];
    this.isSelect = this.element.tagName === 'SELECT';
    this.multiple = this.isSelect && this.element.hasAttribute('multiple');
    this.placeholderText = this.element.getAttribute('placeholder') || '';
    this.inputSize = Math.max(1, this.placeholderText.length);

    this.init();
  }

  init() {
    this.element.style.display = 'none';

    // Crear contenedor e input interno
    this.container = document.createElement('div');
    this.container.className = 'bootstrap-tagsinput';

    this.input = document.createElement('input');
    this.input.type = 'text';
    this.input.placeholder = this.placeholderText;
    this.container.appendChild(this.input);

    // Insertar antes del elemento original
    this.element.parentNode.insertBefore(this.container, this.element);

    this.bindEvents();
    this.loadInitialValues();
  }

  loadInitialValues() {
    if (this.element.tagName === 'INPUT' && this.element.value) {
      this.add(this.element.value);
    } else if (this.isSelect) {
      Array.from(this.element.options).forEach(opt => {
        if (opt.selected && opt.value) {
          this.add(opt.value, true);
        }
      });
    }
  }

  add(item, dontPushVal = false) {
    if (this.options.maxTags && this.itemsArray.length >= this.options.maxTags) return;
    if (item !== false && !item) return;

    if (typeof item === 'string' && this.options.trimValue) {
      item = item.trim();
    }

    if (item.toString().match(/^\s*$/)) return;

    if (this.isSelect && !this.multiple && this.itemsArray.length > 0) {
      this.remove(this.itemsArray[0]);
    }

    // Separar por delimitador si es texto
    if (typeof item === 'string' && this.element.tagName === 'INPUT') {
      const items = item.split(this.options.delimiter);
      if (items.length > 1) {
        items.forEach(i => this.add(i, true));
        if (!dontPushVal) this.pushVal();
        return;
      }
    }

    const itemValue = this.options.itemValue(item);
    const itemText = this.options.itemText.call(this.options, item);
    const tagClass = typeof this.options.tagClass === 'function' 
      ? this.options.tagClass(item) 
      : this.options.tagClass;

    // Evitar duplicados
    const existing = this.itemsArray.find(i => this.options.itemValue(i) === itemValue);
    if (existing && !this.options.allowDuplicates) return;

    this.itemsArray.push(item);

    // Crear elemento visual de la etiqueta
    const tag = document.createElement('span');
    tag.className = `badge ${tagClass}`;
    tag.textContent = itemText;
    tag._itemData = item;

    const removeBtn = document.createElement('span');
    removeBtn.setAttribute('data-role', 'remove');
    tag.appendChild(removeBtn);

    this.container.insertBefore(tag, this.input);
    this.container.insertBefore(document.createTextNode(' '), this.input);

    // Sincronizar con <select> si aplica
    if (this.isSelect) {
      let option = Array.from(this.element.options).find(opt => opt.value == itemValue);
      if (!option) {
        option = new Option(itemText, itemValue, true, true);
        option._itemData = item;
        this.element.appendChild(option);
      } else {
        option.selected = true;
      }
    }

    if (!dontPushVal) this.pushVal();

    if (this.options.maxTags === this.itemsArray.length) {
      this.container.classList.add('bootstrap-tagsinput-max');
    }

    this.element.dispatchEvent(new CustomEvent('itemAdded', { detail: { item } }));
  }

  remove(item, dontPushVal = false) {
    const index = this.itemsArray.indexOf(item);
    if (index === -1) return;

    this.itemsArray.splice(index, 1);

    // Eliminar del DOM
    const badges = this.container.querySelectorAll('.badge');
    badges.forEach(badge => {
      if (badge._itemData === item) badge.remove();
    });

    if (this.isSelect) {
      Array.from(this.element.options).forEach(opt => {
        if (opt._itemData === item || opt.value == this.options.itemValue(item)) {
          opt.remove();
        }
      });
    }

    if (!dontPushVal) this.pushVal();

    if (this.options.maxTags > this.itemsArray.length) {
      this.container.classList.remove('bootstrap-tagsinput-max');
    }

    this.element.dispatchEvent(new CustomEvent('itemRemoved', { detail: { item } }));
  }

  removeAll() {
    [...this.itemsArray].forEach(item => this.remove(item, true));
    this.pushVal();
  }

  pushVal() {
    if (this.element.tagName === 'INPUT') {
      this.element.value = this.itemsArray.map(i => this.options.itemValue(i)).join(this.options.delimiter);
    }
    this.element.dispatchEvent(new Event('change', { bubbles: true }));
  }

  bindEvents() {
    // Enfocar al hacer clic en el contenedor
    this.container.addEventListener('click', (e) => {
      if (e.target.getAttribute('data-role') === 'remove') {
        if (!this.element.disabled) {
          this.remove(e.target.parentElement._itemData);
        }
        return;
      }
      if (!this.element.disabled) {
        this.input.disabled = false;
        this.input.focus();
      }
    });

    // Clases de foco y añadir al perder foco (blur)
    this.input.addEventListener('focusin', () => this.container.classList.add(this.options.focusClass));
    this.input.addEventListener('focusout', () => {
      this.container.classList.remove(this.options.focusClass);
      if (this.options.addOnBlur && this.options.freeInput && this.input.value) {
        this.add(this.input.value);
        this.input.value = '';
      }
    });

    // Teclas de borrado (Backspace / Delete)
    this.input.addEventListener('keydown', (e) => {
      if (this.element.disabled) return;

      if (e.key === 'Backspace' && this.input.selectionStart === 0 && this.input.selectionEnd === 0) {
        const prevBadge = this.input.previousElementSibling;
        if (prevBadge && prevBadge.classList.contains('badge')) {
          this.remove(prevBadge._itemData);
        }
      }
      this.adjustInputSize();
    });

    // Confirmar etiqueta con Enter o Coma
    this.input.addEventListener('keypress', (e) => {
      if (this.element.disabled) return;

      const text = this.input.value;
      const maxLengthReached = this.options.maxChars && text.length >= this.options.maxChars;
      const isConfirmKey = this.options.confirmKeys.includes(e.which || e.keyCode);

      if (this.options.freeInput && (isConfirmKey || maxLengthReached)) {
        if (text.length !== 0) {
          this.add(maxLengthReached ? text.substring(0, this.options.maxChars) : text);
          this.input.value = '';
        }
        e.preventDefault();
      }
      this.adjustInputSize();
    });
  }

  adjustInputSize() {
    const len = this.input.value.length;
    this.input.size = Math.max(this.inputSize, len + Math.ceil(len / 5) + 1);
  }
}

// Auto-inicialización igual que el original
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('input[data-role="tagsinput"], select[multiple][data-role="tagsinput"]')
    .forEach(el => new TagsInput(el));
});
