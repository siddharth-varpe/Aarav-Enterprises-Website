/**
 * Aarav Enterprises — Admin Panel Interactions
 * Handles sidebar disclosure, slug generation, image previews,
 * Markdown toolbar + server-sanitized preview, SEO guidance checks, and dirty-form warnings.
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Admin Sidebar Toggle
    const sidebarToggle = document.querySelector('[data-admin-nav-toggle]');
    const sidebar = document.querySelector('[data-admin-sidebar]');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            const open = sidebar.classList.toggle('is-open');
            sidebarToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    // 2. Character Counters (SEO Title / Meta Description)
    document.querySelectorAll('[data-char-target]').forEach((input) => {
        const counterId = input.getAttribute('data-char-target');
        const counterEl = counterId ? document.getElementById(counterId) : null;
        if (!counterEl) return;

        const updateCount = () => {
            counterEl.textContent = `${input.value.length} characters`;
        };
        input.addEventListener('input', updateCount);
        updateCount();
    });

    // 3. Slug Auto-Generation on Create (stops if user edits slug manually)
    const titleInput = document.querySelector('[data-slug-source]');
    const slugInput = document.querySelector('[data-slug-target]');
    const slugWarning = document.querySelector('[data-slug-change-warning]');
    const originalSlug = slugInput ? slugInput.getAttribute('data-original-slug') : null;

    const toSlug = (text) =>
        text
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');

    if (titleInput && slugInput) {
        let manualSlug = slugInput.getAttribute('data-auto-slug') !== 'true';

        slugInput.addEventListener('input', () => {
            manualSlug = true;
            if (slugWarning && originalSlug) {
                slugWarning.hidden = slugInput.value.trim() === originalSlug;
            }
        });

        titleInput.addEventListener('input', () => {
            if (!manualSlug) {
                slugInput.value = toSlug(titleInput.value);
                slugInput.dispatchEvent(new Event('check-seo'));
            }
        });
    }

    // 4. Image Upload Preview & Client-Side Compression (Prevents Vercel 4.5MB Payload Failures)
    const optimizeImageFile = (file, maxWidth = 1400, quality = 0.84) =>
        new Promise((resolve) => {
            if (!file || !file.type || !file.type.startsWith('image/')) {
                resolve(file);
                return;
            }
            const reader = new FileReader();
            reader.onload = (ev) => {
                const img = new Image();
                img.onload = () => {
                    const needsResize = img.naturalWidth > maxWidth;
                    if (!needsResize && file.size <= 350 * 1024) {
                        resolve(file);
                        return;
                    }
                    const targetW = needsResize ? maxWidth : img.naturalWidth;
                    const targetH = Math.max(1, Math.round((img.naturalHeight / Math.max(1, img.naturalWidth)) * targetW));
                    const canvas = document.createElement('canvas');
                    canvas.width = targetW;
                    canvas.height = targetH;
                    const ctx = canvas.getContext('2d');
                    if (!ctx) {
                        resolve(file);
                        return;
                    }
                    ctx.drawImage(img, 0, 0, targetW, targetH);
                    const tryEncode = (mimeType, ext) =>
                        new Promise((res) => {
                            canvas.toBlob(
                                (blob) => {
                                    if (!blob || (blob.size >= file.size && !needsResize)) {
                                        res(null);
                                        return;
                                    }
                                    const baseName = file.name.replace(/\.[^.]+$/, '') || 'upload';
                                    res(new File([blob], `${baseName}.${ext}`, { type: mimeType, lastModified: Date.now() }));
                                },
                                mimeType,
                                quality
                            );
                        });

                    tryEncode('image/webp', 'webp').then((webpFile) => {
                        if (webpFile) {
                            resolve(webpFile);
                            return;
                        }
                        tryEncode('image/jpeg', 'jpg').then((jpgFile) => {
                            resolve(jpgFile || file);
                        });
                    });
                };
                img.onerror = () => resolve(file);
                img.src = ev.target.result;
            };
            reader.onerror = () => resolve(file);
            reader.readAsDataURL(file);
        });

    let activeImageOptimizations = 0;

    document.querySelectorAll('[data-image-input]').forEach((fileInput) => {
        const previewId = fileInput.getAttribute('data-image-input');
        const previewBox = previewId ? document.getElementById(previewId) : null;

        fileInput.addEventListener('change', async () => {
            const rawFile = fileInput.files && fileInput.files[0];
            if (!rawFile) return;

            activeImageOptimizations += 1;
            let finalFile = rawFile;
            try {
                finalFile = await optimizeImageFile(rawFile);
                if (finalFile !== rawFile && typeof DataTransfer !== 'undefined') {
                    const dt = new DataTransfer();
                    dt.items.add(finalFile);
                    fileInput.files = dt.files;
                }
            } finally {
                activeImageOptimizations = Math.max(0, activeImageOptimizations - 1);
            }

            if (!previewBox) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                previewBox.innerHTML = '';
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Selected image preview';
                previewBox.appendChild(img);
                previewBox.hidden = false;
            };
            reader.readAsDataURL(finalFile);
        });
    });

    document.querySelectorAll('[data-multi-image-input]').forEach((fileInput) => {
        const previewId = fileInput.getAttribute('data-multi-image-input');
        const previewBox = previewId ? document.getElementById(previewId) : null;

        fileInput.addEventListener('change', async () => {
            const rawFiles = Array.from(fileInput.files || []).slice(0, 8);
            if (rawFiles.length === 0) return;

            activeImageOptimizations += 1;
            let finalFiles = rawFiles;
            try {
                finalFiles = await Promise.all(rawFiles.map((f) => optimizeImageFile(f)));
                if (typeof DataTransfer !== 'undefined') {
                    const dt = new DataTransfer();
                    finalFiles.forEach((f) => dt.items.add(f));
                    fileInput.files = dt.files;
                }
            } finally {
                activeImageOptimizations = Math.max(0, activeImageOptimizations - 1);
            }

            if (!previewBox) return;
            previewBox.innerHTML = '';
            finalFiles.forEach((file) => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const item = document.createElement('div');
                    item.className = 'gallery-admin-item stack stack--sm';
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'Additional photograph preview';
                    img.className = 'gallery-admin-item__img';
                    item.appendChild(img);
                    previewBox.appendChild(item);
                };
                reader.readAsDataURL(file);
            });
            previewBox.hidden = false;
        });
    });

    // 4b. Demo Product Asset Gallery Synchronization
    const mainImageFileInput = document.getElementById('field-main_image');
    const demoRadios = document.querySelectorAll('[data-demo-asset-radio]');

    const syncDemoCardState = () => {
        demoRadios.forEach((radio) => {
            radio.closest('.demo-asset-card')?.classList.toggle('is-selected', radio.checked);
        });
    };

    if (demoRadios.length > 0) {
        demoRadios.forEach((radio) => {
            radio.addEventListener('change', syncDemoCardState);
        });

        if (mainImageFileInput) {
            mainImageFileInput.addEventListener('change', () => {
                if (mainImageFileInput.files && mainImageFileInput.files.length > 0) {
                    demoRadios.forEach((radio) => {
                        radio.checked = false;
                    });
                    syncDemoCardState();
                }
            });
        }
    }

    // 5. Markdown Toolbar & Live Server-Sanitized Preview
    const editorBody = document.querySelector('[data-markdown-input]');
    const previewContainer = document.querySelector('[data-markdown-preview]');
    const writeTabBtn = document.querySelector('[data-editor-tab="write"]');
    const previewTabBtn = document.querySelector('[data-editor-tab="preview"]');
    const previewUrl = editorBody ? editorBody.getAttribute('data-preview-url') : null;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    if (editorBody) {
        document.querySelectorAll('[data-md-insert]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-md-insert');
                const start = editorBody.selectionStart;
                const end = editorBody.selectionEnd;
                const selected = editorBody.value.substring(start, end);

                let insertion = '';
                switch (action) {
                    case 'h2':
                        insertion = `\n## ${selected || 'Section Heading'}\n`;
                        break;
                    case 'h3':
                        insertion = `\n### ${selected || 'Subheading'}\n`;
                        break;
                    case 'bold':
                        insertion = `**${selected || 'bold text'}**`;
                        break;
                    case 'italic':
                        insertion = `*${selected || 'emphasized text'}*`;
                        break;
                    case 'ul':
                        insertion = `\n- ${selected || 'List item'}\n- Second item\n`;
                        break;
                    case 'ol':
                        insertion = `\n1. ${selected || 'First step'}\n2. Second step\n`;
                        break;
                    case 'link':
                        insertion = `[${selected || 'Link label'}](https://example.com)`;
                        break;
                    default:
                        return;
                }

                editorBody.setRangeText(insertion, start, end, 'end');
                editorBody.focus();
                editorBody.dispatchEvent(new Event('input'));
            });
        });
    }

    if (writeTabBtn && previewTabBtn && editorBody && previewContainer) {
        writeTabBtn.addEventListener('click', () => {
            writeTabBtn.classList.add('is-active');
            previewTabBtn.classList.remove('is-active');
            editorBody.hidden = false;
            previewContainer.hidden = true;
        });

        previewTabBtn.addEventListener('click', async () => {
            previewTabBtn.classList.add('is-active');
            writeTabBtn.classList.remove('is-active');
            editorBody.hidden = true;
            previewContainer.hidden = false;
            previewContainer.innerHTML = '<p class="text-small">Rendering preview...</p>';

            if (!previewUrl || !csrfToken) {
                previewContainer.innerHTML = '<p class="text-small">Preview unavailable.</p>';
                return;
            }

            try {
                const response = await fetch(previewUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ markdown: editorBody.value }),
                });
                const payload = await response.json();
                previewContainer.innerHTML = payload.html || '<p class="text-small">Nothing to preview yet.</p>';
            } catch {
                previewContainer.innerHTML = '<p class="text-small">Could not render preview.</p>';
            }
        });
    }

    // 6. Live Editorial SEO Checklist (Blog Form)
    const seoChecklist = document.querySelector('[data-seo-checklist]');
    if (seoChecklist) {
        const focusEl = document.getElementById('field-focus_keyword');
        const seoTitleEl = document.getElementById('field-seo_title');
        const metaDescEl = document.getElementById('field-meta_description');
        const excerptEl = document.getElementById('field-excerpt');
        const altEl = document.getElementById('field-featured_image_alt');

        const setCheck = (key, met) => {
            const item = seoChecklist.querySelector(`[data-seo-check="${key}"]`);
            if (item) {
                item.classList.toggle('is-met', Boolean(met));
            }
        };

        const evaluateSeo = () => {
            const focus = (focusEl?.value || '').trim().toLowerCase();
            const title = (seoTitleEl?.value || titleInput?.value || '').trim();
            const desc = (metaDescEl?.value || excerptEl?.value || '').trim();
            const intro = (excerptEl?.value || editorBody?.value.slice(0, 300) || '').toLowerCase();
            const slug = (slugInput?.value || '').trim();
            const alt = (altEl?.value || '').trim();

            setCheck('focus-title', focus !== '' && title.toLowerCase().includes(focus));
            setCheck('focus-intro', focus !== '' && intro.includes(focus));
            setCheck('title-len', title.length >= 25 && title.length <= 65);
            setCheck('desc-len', desc.length >= 70 && desc.length <= 165);
            setCheck('slug-clean', /^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(slug));
            setCheck('alt-present', alt !== '');
        };

        [focusEl, seoTitleEl, metaDescEl, excerptEl, titleInput, slugInput, editorBody, altEl].forEach((el) => {
            if (!el) return;
            el.addEventListener('input', evaluateSeo);
            el.addEventListener('check-seo', evaluateSeo);
        });
        evaluateSeo();
    }

    // 7. Page SEO Live SERP Preview & Noindex Safeguard Toggle
    const serpBox = document.querySelector('[data-serp-preview]');
    if (serpBox) {
        const seoTitleEl = document.getElementById('field-seo_title');
        const metaDescEl = document.getElementById('field-meta_description');
        const canonicalEl = document.getElementById('field-canonical_url');
        const defaultUrl = serpBox.getAttribute('data-default-url') || '';
        const defaultTitle = serpBox.getAttribute('data-default-title') || '';
        const defaultDesc = serpBox.getAttribute('data-default-desc') || '';

        const titleTarget = serpBox.querySelector('[data-serp-title]');
        const urlTarget = serpBox.querySelector('[data-serp-url]');
        const descTarget = serpBox.querySelector('[data-serp-desc]');

        const refreshSerp = () => {
            if (titleTarget) titleTarget.textContent = seoTitleEl?.value.trim() || defaultTitle;
            if (urlTarget) urlTarget.textContent = canonicalEl?.value.trim() || defaultUrl;
            if (descTarget) descTarget.textContent = metaDescEl?.value.trim() || defaultDesc;
        };

        [seoTitleEl, metaDescEl, canonicalEl].forEach((el) => el?.addEventListener('input', refreshSerp));
        refreshSerp();
    }

    const indexSelect = document.querySelector('[data-indexable-select]');
    const noindexConfirmWrap = document.querySelector('[data-noindex-confirm]');
    if (indexSelect && noindexConfirmWrap) {
        const syncNoindexWrap = () => {
            noindexConfirmWrap.hidden = indexSelect.value === '1';
        };
        indexSelect.addEventListener('change', syncNoindexWrap);
        syncNoindexWrap();
    }

    // 8. Unsaved Changes Warning, Error Focus Scroll & Safe Submit State
    const errorNotice = document.querySelector('#admin-main .notice--error');
    if (errorNotice) {
        errorNotice.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    const guardedForm = document.querySelector('[data-unsaved-guard]');
    if (guardedForm) {
        let isDirty = false;
        let isSubmitting = false;

        guardedForm.addEventListener('input', () => {
            isDirty = true;
        });

        guardedForm.addEventListener('submit', (event) => {
            if (activeImageOptimizations > 0) {
                event.preventDefault();
                window.setTimeout(() => {
                    if (activeImageOptimizations === 0 && !isSubmitting) {
                        guardedForm.requestSubmit(event.submitter || undefined);
                    }
                }, 120);
                return;
            }

            isSubmitting = true;
            const submitter = event.submitter;
            if (submitter && submitter.tagName === 'BUTTON') {
                window.setTimeout(() => {
                    submitter.dataset.originalText = submitter.textContent;
                    submitter.textContent = 'Saving...';
                    submitter.disabled = true;
                }, 0);
            }
        });

        window.addEventListener('beforeunload', (event) => {
            if (isDirty && !isSubmitting) {
                event.preventDefault();
                event.returnValue = '';
            }
        });
    }

    // 9. Confirmation Prompts via data-confirm (CSP-safe replacement for inline onsubmit)
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Are you sure?';
            if (! window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // 10. Dynamic Product Specification Repeater
    document.querySelectorAll('[data-spec-repeater]').forEach((repeater) => {
        const list = repeater.querySelector('[data-spec-list]');
        const addBtn = repeater.querySelector('[data-spec-add]');
        const tpl = repeater.querySelector('[data-spec-template]');
        if (!list || !addBtn || !tpl) return;

        let nextIndex = list.querySelectorAll('[data-spec-row]').length;

        addBtn.addEventListener('click', () => {
            const fragment = tpl.content.cloneNode(true);
            const row = fragment.querySelector('[data-spec-row]');
            if (!row) return;

            row.querySelectorAll('input').forEach((input) => {
                input.name = input.name.replace('__INDEX__', String(nextIndex));
            });

            nextIndex += 1;
            list.appendChild(fragment);
            const firstInput = row.querySelector('input');
            firstInput?.focus();
        });

        list.addEventListener('click', (event) => {
            const removeBtn = event.target.closest('[data-spec-remove]');
            if (!removeBtn) return;

            const row = removeBtn.closest('[data-spec-row]');
            if (row) {
                row.remove();
            }
        });
    });

    // 11. Multi-Image Preview for Additional Product Photographs
    document.querySelectorAll('[data-multi-image-input]').forEach((fileInput) => {
        const previewId = fileInput.getAttribute('data-multi-image-input');
        const previewBox = previewId ? document.getElementById(previewId) : null;
        if (!previewBox) return;

        fileInput.addEventListener('change', () => {
            const files = Array.from(fileInput.files || []);
            previewBox.innerHTML = '';

            if (files.length === 0) {
                previewBox.hidden = true;
                return;
            }

            previewBox.hidden = false;

            files.forEach((file, idx) => {
                const item = document.createElement('div');
                item.className = 'gallery-admin-item stack stack--sm';

                const img = document.createElement('img');
                img.className = 'gallery-admin-item__img';
                img.alt = `Selected upload preview ${idx + 1}`;

                const altInput = document.createElement('input');
                altInput.type = 'text';
                altInput.name = `additional_image_alts[${idx}]`;
                altInput.placeholder = 'Optional alt text';
                altInput.className = 'form-control';
                altInput.maxLength = 255;

                const reader = new FileReader();
                reader.onload = (e) => {
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);

                item.appendChild(img);
                item.appendChild(altInput);
                previewBox.appendChild(item);
            });
        });
    });

    // 12. Interactive Tag-Based Supporting Keywords Editor & Page SEO Checklist
    document.querySelectorAll('[data-keyword-tags-field]').forEach((fieldWrap) => {
        const sourceInput = fieldWrap.querySelector('[data-keyword-tags-source]');
        const widget = fieldWrap.querySelector('[data-keyword-tags-widget]');
        const listEl = fieldWrap.querySelector('[data-keyword-tags-list]');
        const entryInput = fieldWrap.querySelector('[data-keyword-tags-entry]');
        const addBtn = fieldWrap.querySelector('[data-keyword-tags-add]');

        if (!sourceInput || !widget || !listEl || !entryInput || !addBtn) {
            return;
        }

        const parseKeywords = (raw) => {
            const seen = new Set();
            return (raw || '')
                .split(/[\r\n,]+/)
                .map((part) => part.trim())
                .filter((part) => {
                    if (!part) return false;
                    const lower = part.toLowerCase();
                    if (seen.has(lower)) return false;
                    seen.add(lower);
                    return true;
                });
        };

        let tags = parseKeywords(sourceInput.value);

        const syncSource = () => {
            sourceInput.value = tags.join(', ');
            sourceInput.dispatchEvent(new Event('input', { bubbles: true }));
        };

        const renderTags = () => {
            listEl.innerHTML = '';

            if (tags.length === 0) {
                const emptyHint = document.createElement('span');
                emptyHint.className = 'text-small';
                emptyHint.textContent = 'No supporting keywords added yet.';
                listEl.appendChild(emptyHint);
                return;
            }

            tags.forEach((tag, index) => {
                const pill = document.createElement('span');
                pill.className = 'keyword-tag';

                const labelBtn = document.createElement('button');
                labelBtn.type = 'button';
                labelBtn.className = 'keyword-tag__label';
                labelBtn.textContent = tag;
                labelBtn.title = 'Click to edit this keyword';
                labelBtn.addEventListener('click', () => {
                    tags.splice(index, 1);
                    syncSource();
                    renderTags();
                    entryInput.value = tag;
                    entryInput.focus();
                    entryInput.select();
                });

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'keyword-tag__remove';
                removeBtn.setAttribute('aria-label', `Remove keyword ${tag}`);
                removeBtn.textContent = '×';
                removeBtn.addEventListener('click', () => {
                    tags.splice(index, 1);
                    syncSource();
                    renderTags();
                });

                pill.appendChild(labelBtn);
                pill.appendChild(removeBtn);
                listEl.appendChild(pill);
            });
        };

        const addFromEntry = () => {
            const additions = parseKeywords(entryInput.value);
            if (additions.length === 0) return;

            const existingLower = new Set(tags.map((t) => t.toLowerCase()));
            let changed = false;

            additions.forEach((kw) => {
                if (!existingLower.has(kw.toLowerCase())) {
                    tags.push(kw);
                    existingLower.add(kw.toLowerCase());
                    changed = true;
                }
            });

            entryInput.value = '';
            if (changed) {
                syncSource();
                renderTags();
            }
        };

        entryInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ',') {
                event.preventDefault();
                addFromEntry();
            }
        });

        addBtn.addEventListener('click', addFromEntry);

        sourceInput.hidden = true;
        widget.hidden = false;
        renderTags();
    });

    const pageSeoChecklist = document.querySelector('[data-page-seo-checklist]');
    if (pageSeoChecklist) {
        const titleEl = document.getElementById('field-seo_title');
        const descEl = document.getElementById('field-meta_description');
        const focusEl = document.getElementById('field-focus_keyword');
        const supportingEl = document.getElementById('field-supporting_keywords_input');
        const intentEl = document.getElementById('field-search_intent');

        const toggleCheck = (key, met) => {
            const row = pageSeoChecklist.querySelector(`[data-page-seo-check="${key}"]`);
            if (row) {
                row.classList.toggle('is-met', Boolean(met));
            }
        };

        const refreshPageChecklist = () => {
            toggleCheck('title', (titleEl?.value || '').trim().length > 0);
            toggleCheck('description', (descEl?.value || '').trim().length > 0);
            toggleCheck('focus', (focusEl?.value || '').trim().length > 0);
            toggleCheck('supporting', (supportingEl?.value || '').trim().length > 0);
            toggleCheck('intent', (intentEl?.value || '').trim().length > 0);
        };

        [titleEl, descEl, focusEl, supportingEl].forEach((el) => el?.addEventListener('input', refreshPageChecklist));
        intentEl?.addEventListener('change', refreshPageChecklist);
        refreshPageChecklist();
    }

    // Admin Blog Filter Dropdown (Opens Below Trigger, Outside-Click & Escape Close)
    document.querySelectorAll('[data-admin-filter-menu]').forEach((menu) => {
        const trigger = menu.querySelector('[data-admin-filter-trigger]');
        const panel = menu.querySelector('[data-admin-filter-panel]');
        if (!trigger || !panel) return;

        const closePanel = (returnFocus = false) => {
            panel.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            if (returnFocus) trigger.focus();
        };

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = trigger.getAttribute('aria-expanded') === 'true';
            panel.hidden = isOpen;
            trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
        });

        document.addEventListener('click', (event) => {
            if (!menu.contains(event.target)) {
                closePanel(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && trigger.getAttribute('aria-expanded') === 'true') {
                closePanel(true);
            }
        });
    });

    // Inline Disclosure Panels (e.g. Add Blog Category Form)
    document.querySelectorAll('[data-admin-disclosure-toggle]').forEach((toggleBtn) => {
        const panelId = toggleBtn.getAttribute('data-admin-disclosure-toggle');
        const panel = panelId ? document.getElementById(panelId) : null;
        if (!panel) return;

        const setOpen = (isOpen) => {
            panel.hidden = !isOpen;
            toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (isOpen) {
                panel.querySelector('input, textarea, select')?.focus();
            }
        };

        toggleBtn.addEventListener('click', () => {
            setOpen(panel.hidden);
        });

        panel.querySelectorAll(`[data-admin-disclosure-close="${panelId}"]`).forEach((closeBtn) => {
            closeBtn.addEventListener('click', () => {
                setOpen(false);
                toggleBtn.focus();
            });
        });
    });

    // Progressive Downward-Opening Select Dropdowns Across Admin Forms
    const adminSelectInstances = [];
    const closeAllAdminSelects = (except = null) => {
        adminSelectInstances.forEach((inst) => {
            if (inst !== except) inst.close(false);
        });
    };

    document.querySelectorAll('select.form-control').forEach((select) => {
        if (select.multiple || select.dataset.nativeSelect === 'true') return;

        const wrap = document.createElement('div');
        wrap.className = 'admin-select';
        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);

        select.classList.add('admin-select__native');
        select.setAttribute('aria-hidden', 'true');
        select.tabIndex = -1;

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'form-control admin-select__trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        if (select.getAttribute('aria-invalid')) {
            trigger.setAttribute('aria-invalid', select.getAttribute('aria-invalid'));
        }
        if (select.getAttribute('aria-describedby')) {
            trigger.setAttribute('aria-describedby', select.getAttribute('aria-describedby'));
        }

        const labelSpan = document.createElement('span');
        labelSpan.className = 'admin-select__label';

        const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        chevron.setAttribute('class', 'admin-select__chevron');
        chevron.setAttribute('width', '14');
        chevron.setAttribute('height', '14');
        chevron.setAttribute('viewBox', '0 0 24 24');
        chevron.setAttribute('fill', 'none');
        chevron.setAttribute('stroke', 'currentColor');
        chevron.setAttribute('stroke-width', '2');
        chevron.setAttribute('stroke-linecap', 'round');
        chevron.setAttribute('stroke-linejoin', 'round');
        chevron.setAttribute('aria-hidden', 'true');
        const polyline = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
        polyline.setAttribute('points', '6 9 12 15 18 9');
        chevron.appendChild(polyline);

        trigger.appendChild(labelSpan);
        trigger.appendChild(chevron);

        const list = document.createElement('ul');
        list.className = 'admin-select__list';
        list.setAttribute('role', 'listbox');
        list.hidden = true;

        const syncDisplay = () => {
            const selectedOption = select.options[select.selectedIndex] || select.options[0];
            labelSpan.textContent = selectedOption ? selectedOption.textContent.trim() : '';

            list.querySelectorAll('.admin-select__option').forEach((optBtn) => {
                const isSelected = optBtn.dataset.value === select.value;
                optBtn.classList.toggle('is-selected', isSelected);
                optBtn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            });
        };

        Array.from(select.options).forEach((option) => {
            const li = document.createElement('li');
            li.setAttribute('role', 'none');

            const optBtn = document.createElement('button');
            optBtn.type = 'button';
            optBtn.className = 'admin-select__option';
            optBtn.setAttribute('role', 'option');
            optBtn.dataset.value = option.value;
            optBtn.textContent = option.textContent.trim();
            if (option.disabled) optBtn.disabled = true;

            optBtn.addEventListener('click', (event) => {
                event.stopPropagation();
                if (select.value !== option.value) {
                    select.value = option.value;
                    select.dispatchEvent(new Event('input', { bubbles: true }));
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                }
                syncDisplay();
                instance.close(true);
            });

            li.appendChild(optBtn);
            list.appendChild(li);
        });

        wrap.appendChild(trigger);
        wrap.appendChild(list);

        const instance = {
            close(returnFocus = false) {
                if (list.hidden) return;
                list.hidden = true;
                wrap.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
                if (returnFocus) trigger.focus();
            },
            open() {
                closeAllAdminSelects(instance);
                list.hidden = false;
                wrap.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
            },
        };
        adminSelectInstances.push(instance);

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            if (list.hidden) {
                instance.open();
            } else {
                instance.close(false);
            }
        });

        if (select.id) {
            document.querySelectorAll(`label[for="${CSS.escape(select.id)}"]`).forEach((lbl) => {
                lbl.addEventListener('click', (event) => {
                    event.preventDefault();
                    trigger.focus();
                    instance.open();
                });
            });
        }

        select.addEventListener('change', syncDisplay);
        syncDisplay();
    });

    document.addEventListener('click', (event) => {
        adminSelectInstances.forEach((inst) => {
            if (!event.target.closest?.('.admin-select')) {
                inst.close(false);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAllAdminSelects(null);
        }
    });
});
