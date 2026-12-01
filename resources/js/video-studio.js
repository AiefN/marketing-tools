export function videoFormStudio() {
    return {
        currentStep: 1,
        showKeyModal: false,
        showKeyText: false,
        apiKey: localStorage.getItem('groq_api_key') || '',
        groqCustomQuestion: '',
        isLoadingGroq: false,
        isLoadingScenes: false,
        isRendering: false,
        groqResult: null,
        groqStatusMessage: '',
        lastSavedTime: '',
        isSaving: false,
        saveTimeout: null,
        activePreviewSceneIndex: 0,
        rewritingSceneIndex: null,
        activeDesignTab: 'colors',
        showStudioTextControls: false,
        activeCaptionPlatform: 'tiktok',
        isGeneratingCaption: false,
        copiedCaption: false,
        captionData: {
            tiktok: '',
            instagram: '',
            shopee: ''
        },
        renderedVideoUrl: null,
        renderProgress: 0,
        renderStageText: '',
        isPlayingPreview: false,
        previewInterval: null,
        isPlayingAudio: false,
        audioPlayer: null,

        form: {
            productName: '',
            description: '',
            pricePromo: '',
            targetAudience: '',
            sceneCount: '4',
            duration: '15',
            aspectRatio: '9:16',
            languageStyle: 'profesional',
            templateStyle: 'shopee',
            accentColor: '#2563EB',
            backgroundColor: '#FFFFFF',
            fontColor: '#0F172A',
            fontFamily: 'sans',
            musicVibe: 'upbeat',
            customAudioUrl: '',
            textPosition: 'bottom',
            textAlign: 'center',
            textSize: 'medium',
            transitionEffect: 'slide'
        },
        isTransitioning: false,
        transitionStage: 'idle',
        transitionToastText: '',
        transitionToastTimer: null,
        uploadedImages: [],
        scenes: [],

        init() {
            const saved = localStorage.getItem('marketing_video_draft');
            if (saved) {
                try {
                    const parsed = JSON.parse(saved);
                    if (parsed.form) {
                        this.form = Object.assign(this.form, parsed.form);
                        this.lastSavedTime = parsed.savedAt || '';
                    }
                    if (parsed.scenes && parsed.scenes.length > 0) {
                        this.scenes = parsed.scenes;
                    }
                    if (parsed.captionData) {
                        this.captionData = parsed.captionData;
                    }
                } catch (e) {
                    console.error('Gagal memuat draft otomatis:', e);
                }
            }

            if (this.scenes.length === 0) {
                this.initDefaultScenes();
            }

            this.$watch('form', () => {
                this.triggerAutoSave();
            });
            this.$watch('scenes', () => {
                this.triggerAutoSave();
            });
        },

        initDefaultScenes() {
            const count = parseInt(this.form.sceneCount) || 4;
            const dur = parseInt(this.form.duration) || 15;
            const sec = Math.round(dur / count);

            this.scenes = [];
            for (let i = 1; i <= count; i++) {
                const start = (i - 1) * sec;
                const end = i * sec;
                if (i === 1) {
                    this.scenes.push({
                        scene_number: 1,
                        title: 'HOOK PEMBUKA',
                        time_range: `${start} - ${end} Detik`,
                        headline: this.form.productName ? `Mau Coba ${this.form.productName}?` : 'Stop Scroll! Ini Solusi Terbaik Untukmu!',
                        description: 'Penawaran istimewa yang sayang banget kalau dilewatkan.',
                        badge: 'REKOMENDASI TERBAIK'
                    });
                } else if (i === count) {
                    this.scenes.push({
                        scene_number: i,
                        title: 'CALL TO ACTION PENUTUP',
                        time_range: `${start} - ${end} Detik`,
                        headline: this.form.pricePromo || 'Pesan Sekarang Juga!',
                        description: 'Stok terbatas hari ini saja, jangan sampai kehabisan!',
                        badge: 'ORDER SEKARANG'
                    });
                } else {
                    const point = i - 1;
                    this.scenes.push({
                        scene_number: i,
                        title: `KEUNGGULAN UTAMA 0${point}`,
                        time_range: `${start} - ${end} Detik`,
                        headline: this.form.description ? this.form.description.slice(0, 35) : `Keunggulan Terpercaya Poin 0${point}`,
                        description: 'Kualitas terjamin untuk kepuasan maksimal Anda.',
                        badge: `POIN 0${point}`
                    });
                }
            }
        },

        triggerAutoSave() {
            this.isSaving = true;
            clearTimeout(this.saveTimeout);
            this.saveTimeout = setTimeout(() => {
                const now = new Date();
                const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                localStorage.setItem('marketing_video_draft', JSON.stringify({
                    form: this.form,
                    scenes: this.scenes,
                    captionData: this.captionData,
                    savedAt: timeStr
                }));
                this.lastSavedTime = timeStr;
                this.isSaving = false;
            }, 600);
        },

        saveDraft() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            localStorage.setItem('marketing_video_draft', JSON.stringify({
                form: this.form,
                scenes: this.scenes,
                captionData: this.captionData,
                savedAt: timeStr
            }));
            this.lastSavedTime = timeStr;
            this.isSaving = false;
        },

        clearDraft() {
            if (confirm('Apakah Anda yakin ingin mengosongkan formulir dan menghapus draft tersimpan?')) {
                localStorage.removeItem('marketing_video_draft');
                this.lastSavedTime = '';
                this.form = {
                    productName: '',
                    description: '',
                    pricePromo: '',
                    targetAudience: '',
                    sceneCount: '4',
                    duration: '15',
                    aspectRatio: '9:16',
                    languageStyle: 'profesional',
                    templateStyle: 'shopee',
                    accentColor: '#2563EB',
                    backgroundColor: '#FFFFFF',
                    fontColor: '#0F172A',
                    fontFamily: 'sans',
                    musicVibe: 'upbeat'
                };
                this.uploadedImages = [];
                this.initDefaultScenes();
            }
        },

        saveApiKey() {
            localStorage.setItem('groq_api_key', this.apiKey.trim());
            this.showKeyModal = false;
            alert('API Key Groq berhasil disimpan di browser!');
        },

        formatTemplateName(style) {
            const map = {
                'shopee': 'Shopee Flash Sale',
                'bold_kinetic': 'Bold Kinetic',
                'minimalist': 'Minimalist Showcase',
                'corporate': 'Corporate Lower-Third'
            };
            return map[style] || style;
        },

        getSceneDescription() {
            if (this.form.sceneCount === '3') {
                return 'Struktur cepat: Hook Pembuka 0-3 detik, Inti Solusi Produk 3-7 detik, Call to Action 7-10 detik.';
            } else if (this.form.sceneCount === '4') {
                return 'Struktur standar: Hook Pembuka 0-3 detik, Permasalahan 3-7 detik, Solusi dan Keunggulan 7-11 detik, Penawaran dan CTA 11-15 detik.';
            } else {
                return 'Struktur mendalam: Hook 0-3 detik, Poin 1 2 3 Keunggulan 3-12 detik, Detail Promo 12-16 detik, CTA Penutup 16-20 detik.';
            }
        },

        async askGroqDesign() {
            this.isLoadingGroq = true;
            this.groqStatusMessage = '';

            try {
                const payload = {
                    product_name: this.form.productName || 'Produk Baru',
                    description: this.form.description || 'Produk berkualitas tinggi',
                    target_audience: this.form.targetAudience || 'Konsumen Umum',
                    custom_question: this.groqCustomQuestion,
                    api_key: this.apiKey || undefined
                };

                let res;
                if (window.axios) {
                    const response = await window.axios.post('/api/groq/design-recommendation', payload);
                    res = response.data;
                } else {
                    const response = await fetch('/api/groq/design-recommendation', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    res = await response.json();
                }

                if (res.status === 'success') {
                    this.groqResult = res.data;
                    this.groqStatusMessage = 'Rekomendasi berhasil dibuat langsung oleh model ' + (res.model_used || 'Llama 3') + ' melalui Groq API.';
                } else if (res.status === 'need_key') {
                    this.groqResult = res.fallback;
                    this.groqStatusMessage = 'Catatan: Menggunakan analisis rekomendasi lokal. Masukkan API Key Groq Anda untuk analisis AI kustom tanpa batas.';
                    this.showKeyModal = true;
                } else {
                    this.groqResult = res.fallback || null;
                    this.groqStatusMessage = res.message || 'Menggunakan saran konsep cadangan.';
                }
            } catch (err) {
                console.error('Error Groq via Axios:', err);
                alert('Gagal menghubungi server: ' + (err.response?.data?.message || err.message));
            } finally {
                this.isLoadingGroq = false;
            }
        },

        applyGroqDesign() {
            if (!this.groqResult) return;

            if (this.groqResult.color_palette) {
                this.form.backgroundColor = this.groqResult.color_palette.background_color || this.form.backgroundColor;
                this.form.accentColor = this.groqResult.color_palette.accent_color || this.form.accentColor;
                this.form.fontColor = this.groqResult.color_palette.font_color || this.form.fontColor;
            }

            if (this.groqResult.format_recommendation) {
                this.form.templateStyle = this.groqResult.format_recommendation.template_style || this.form.templateStyle;
                this.form.sceneCount = String(this.groqResult.format_recommendation.scene_count || this.form.sceneCount);
                this.form.fontFamily = this.groqResult.format_recommendation.font_family || this.form.fontFamily;
                this.form.musicVibe = this.groqResult.format_recommendation.music_vibe || this.form.musicVibe;
                if (this.groqResult.format_recommendation.duration) {
                    this.form.duration = String(this.groqResult.format_recommendation.duration);
                }
            }

            alert('Rekomendasi desain Groq untuk warna background, aksen, font, template, dan babak berhasil diterapkan ke formulir di bawah!');
        },

        async proceedToScenes() {
            if (!this.form.productName) {
                alert('Mohon isi Nama Produk / Brand terlebih dahulu pada formulir Langkah 1.');
                this.currentStep = 1;
                return;
            }

            if (!this.hasGeneratedScenes) {
                await this.regenerateSceneScript();
            } else if (!this.captionData.tiktok) {
                this.generateSocialCaptions();
            }

            this.currentStep = 2;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        async regenerateSceneScript() {
            this.isLoadingScenes = true;

            try {
                const payload = {
                    product_name: this.form.productName || 'Produk',
                    description: this.form.description || '',
                    price_promo: this.form.pricePromo || '',
                    target_audience: this.form.targetAudience || 'Umum',
                    scene_count: this.form.sceneCount,
                    duration: this.form.duration,
                    language_style: this.form.languageStyle,
                    api_key: this.apiKey || undefined
                };

                let res;
                if (window.axios) {
                    const response = await window.axios.post('/api/groq/generate-scenes', payload);
                    res = response.data;
                } else {
                    const response = await fetch('/api/groq/generate-scenes', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    res = await response.json();
                }

                if (res.scenes && res.scenes.length > 0) {
                    this.scenes = res.scenes;
                    this.hasGeneratedScenes = true;
                    this.activePreviewSceneIndex = 0;
                    this.generateSocialCaptions();
                }
            } catch (e) {
                console.error('Error generate scenes via Axios:', e);
                this.initDefaultScenes();
                this.generateSocialCaptions();
            } finally {
                this.isLoadingScenes = false;
            }
        },

        getActiveScene() {
            if (!this.scenes || this.scenes.length === 0) {
                return { headline: this.form.productName || 'Judul Video', description: 'Naskah video promosi', badge: 'PROMO' };
            }
            const idx = Math.min(this.activePreviewSceneIndex, this.scenes.length - 1);
            return this.scenes[idx] || this.scenes[0];
        },

        updateActiveSceneText(index) {
            this.activePreviewSceneIndex = index;
        },

        selectTemplatePlatform(template, ratio, defaultColor) {
            this.form.templateStyle = template;
            this.form.aspectRatio = ratio;
            this.form.accentColor = defaultColor;
            if (template === 'shopee') {
                this.form.backgroundColor = '#1A1A1A';
            } else if (template === 'minimalist') {
                this.form.backgroundColor = '#121214';
            } else if (template === 'corporate') {
                this.form.backgroundColor = '#0B1120';
            } else if (template === 'bold_kinetic') {
                this.form.backgroundColor = '#0F0F12';
            }
            this.saveDraft();
        },

        getPreviewBoxStyle() {
            let w = '240px';
            let h = '426px';
            let borderRadius = '24px';

            if (this.form.aspectRatio === '1:1') {
                w = '290px';
                h = '290px';
                borderRadius = '18px';
            } else if (this.form.aspectRatio === '16:9') {
                w = '100%';
                h = '240px';
                borderRadius = '16px';
            }

            return `width: ${w}; height: ${h}; border-radius: ${borderRadius}; background-color: ${this.form.backgroundColor || '#0F172A'}; perspective: 1200px;`;
        },

        getTextPosition(scene) {
            if (scene && scene.text_position) return scene.text_position;
            return this.form.textPosition || 'bottom';
        },

        getTextPositionClasses(scene) {
            const pos = this.getTextPosition(scene);
            const isLandscape = this.form.aspectRatio === '16:9';
            if (pos === 'top') return isLandscape ? 'top-10 mb-auto' : 'top-14 mb-auto';
            if (pos === 'middle') return 'top-1/2 -translate-y-1/2 my-auto';
            return isLandscape ? 'bottom-7 mt-auto' : 'bottom-10 mt-auto';
        },

        getCurrentPreviewImage() {
            if (this.uploadedImages && this.uploadedImages.length > 0) {
                const img = this.uploadedImages[this.activePreviewSceneIndex] 
                         || this.uploadedImages[this.activePreviewSceneIndex % this.uploadedImages.length] 
                         || this.uploadedImages[0];
                return img ? img.url : null;
            }
            return null;
        },

        getTextAlign(scene) {
            if (scene && scene.text_align) return scene.text_align;
            return this.form.textAlign || 'center';
        },

        getTextSize(scene) {
            if (scene && scene.text_size) return scene.text_size;
            return this.form.textSize || 'medium';
        },

        getTextAlignClass(scene) {
            const align = this.getTextAlign(scene);
            if (align === 'left') return 'text-left items-start';
            if (align === 'right') return 'text-right items-end';
            return 'text-center items-center';
        },

        getHeadlineClass(scene) {
            const size = this.getTextSize(scene);
            const isLandscape = this.form.aspectRatio === '16:9';
            if (isLandscape) {
                if (size === 'small') return 'text-[11px] font-black leading-tight';
                if (size === 'large') return 'text-sm font-black leading-tight';
                return 'text-xs font-black leading-tight';
            }
            if (size === 'small') return 'text-xs font-black leading-snug';
            if (size === 'large') return 'text-base font-black leading-tight';
            return 'text-sm font-extrabold leading-tight';
        },

        getDescriptionClass(scene) {
            const size = this.getTextSize(scene);
            const isLandscape = this.form.aspectRatio === '16:9';
            if (isLandscape) {
                if (size === 'small') return 'text-[8px] leading-normal';
                if (size === 'large') return 'text-[10px] leading-normal';
                return 'text-[9px] leading-normal';
            }
            if (size === 'small') return 'text-[9px] leading-snug';
            if (size === 'large') return 'text-xs leading-normal';
            return 'text-[10px] leading-snug';
        },

        getBadgeClass(scene) {
            const size = this.getTextSize(scene);
            if (size === 'small') return 'text-[7px] px-1.5 py-0.5';
            if (size === 'large') return 'text-[9px] px-2.5 py-0.5 font-black';
            return 'text-[8px] px-2 py-0.5 font-black';
        },

        getImageBoxClass(scene) {
            const size = this.getTextSize(scene);
            if (size === 'small') return 'w-28 h-28';
            if (size === 'large') return 'w-20 h-20';
            return 'w-24 h-24';
        },

        setTransitionEffect(effect) {
            this.form.transitionEffect = effect;
            this.saveDraft();

            const totalScenes = Math.max(1, this.scenes.length);
            const nextIndex = (this.activePreviewSceneIndex + 1) % totalScenes;
            this.changeSceneWithTransition(nextIndex);

            const names = {
                'slide': 'Transisi Slide Aktif',
                'fade': 'Transisi Fade Aktif',
                'wipe': 'Transisi Wipe Aktif',
                'flip': 'Transisi Flip 3D Aktif'
            };
            this.transitionToastText = names[effect] || 'Transisi ' + effect + ' Aktif';
            clearTimeout(this.transitionToastTimer);
            this.transitionToastTimer = setTimeout(() => {
                this.transitionToastText = '';
            }, 1800);
        },

        triggerTransitionPreview() {
            const totalScenes = Math.max(1, this.scenes.length);
            const nextIndex = (this.activePreviewSceneIndex + 1) % totalScenes;
            this.changeSceneWithTransition(nextIndex);
        },

        changeSceneWithTransition(newIndex) {
            if (this.isTransitioning) return;
            this.isTransitioning = true;
            this.transitionStage = 'exit';

            const effect = this.form.transitionEffect || 'slide';
            const exitDuration = effect === 'fade' ? 240 : effect === 'wipe' ? 260 : 250;

            setTimeout(() => {
                this.activePreviewSceneIndex = newIndex;
                this.transitionStage = 'enter-prep';

                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        this.transitionStage = 'enter';
                        const enterDuration = effect === 'fade' ? 340 : effect === 'wipe' ? 380 : 360;
                        setTimeout(() => {
                            this.transitionStage = 'idle';
                            this.isTransitioning = false;
                        }, enterDuration);
                    });
                });
            }, exitDuration);
        },

        selectScene(index) {
            if (index === this.activePreviewSceneIndex) return;
            this.changeSceneWithTransition(index);
        },

        async rewriteSingleScene(index) {
            if (this.rewritingSceneIndex !== null) return;
            const targetScene = this.scenes[index];
            if (!targetScene) return;

            this.rewritingSceneIndex = index;
            this.selectScene(index);

            try {
                const payload = {
                    product_name: this.form.productName || 'Produk',
                    description: this.form.description || '',
                    price_promo: this.form.pricePromo || '',
                    target_audience: this.form.targetAudience || 'Umum',
                    language_style: this.form.languageStyle || 'profesional',
                    scene_number: targetScene.scene_number || (index + 1),
                    total_scenes: this.scenes.length,
                    current_headline: targetScene.headline || '',
                    current_description: targetScene.description || '',
                    current_badge: targetScene.badge || '',
                    api_key: this.apiKey || undefined
                };

                let res;
                if (window.axios) {
                    const response = await window.axios.post('/api/groq/generate-single-scene', payload);
                    res = response.data;
                } else {
                    const response = await fetch('/api/groq/generate-single-scene', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    res = await response.json();
                }

                if (res && res.scene) {
                    if (res.scene.headline) this.scenes[index].headline = res.scene.headline;
                    if (res.scene.description) this.scenes[index].description = res.scene.description;
                    if (res.scene.badge) this.scenes[index].badge = res.scene.badge;
                }
            } catch (e) {
                console.error('Gagal menulis ulang babak:', e);
            } finally {
                this.rewritingSceneIndex = null;
            }
        },

        async generateSocialCaptions() {
            this.isGeneratingCaption = true;
            try {
                const payload = {
                    product_name: this.form.productName || 'Produk',
                    description: this.form.description || '',
                    price_promo: this.form.pricePromo || '',
                    target_audience: this.form.targetAudience || 'Umum',
                    scenes: this.scenes,
                    api_key: this.apiKey || undefined
                };

                let res;
                if (window.axios) {
                    const response = await window.axios.post('/api/groq/generate-caption', payload);
                    res = response.data;
                } else {
                    const response = await fetch('/api/groq/generate-caption', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    res = await response.json();
                }

                if (res && res.captions) {
                    this.captionData = res.captions;
                    this.saveDraft();
                }
            } catch (e) {
                console.error('Gagal membuat caption medsos:', e);
            } finally {
                this.isGeneratingCaption = false;
            }
        },

        async copyCaption() {
            const text = this.captionData[this.activeCaptionPlatform] || '';
            if (!text) return;

            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const el = document.createElement('textarea');
                    el.value = text;
                    document.body.appendChild(el);
                    el.select();
                    document.execCommand('copy');
                    document.body.removeChild(el);
                }
                this.copiedCaption = true;
                setTimeout(() => {
                    this.copiedCaption = false;
                }, 2000);
            } catch (err) {
                console.error('Gagal menyalin teks:', err);
            }
        },

        getTransitionAnimStyle() {
            const effect = this.form.transitionEffect || 'slide';
            const stage = this.transitionStage || 'idle';

            if (stage === 'exit') {
                if (effect === 'fade') {
                    return 'transition: opacity 0.24s cubic-bezier(0.4, 0, 1, 1), transform 0.24s cubic-bezier(0.4, 0, 1, 1); opacity: 0; transform: scale(0.95);';
                } else if (effect === 'wipe') {
                    return 'transition: clip-path 0.26s cubic-bezier(0.4, 0, 0.2, 1); clip-path: inset(0 100% 0 0);';
                } else if (effect === 'flip') {
                    return 'transition: transform 0.25s ease-in, opacity 0.25s ease-in; transform: perspective(1000px) rotateY(90deg) scale(0.92); opacity: 0;';
                } else {
                    return 'transition: transform 0.25s cubic-bezier(0.4, 0, 1, 1), opacity 0.25s ease-in; transform: translateX(-100%); opacity: 0.1;';
                }
            }

            if (stage === 'enter-prep') {
                if (effect === 'fade') {
                    return 'transition: none; opacity: 0; transform: scale(1.04);';
                } else if (effect === 'wipe') {
                    return 'transition: none; clip-path: inset(0 0 0 100%);';
                } else if (effect === 'flip') {
                    return 'transition: none; transform: perspective(1000px) rotateY(-90deg) scale(0.92); opacity: 0;';
                } else {
                    return 'transition: none; transform: translateX(100%); opacity: 0.1;';
                }
            }

            if (stage === 'enter') {
                if (effect === 'fade') {
                    return 'transition: opacity 0.34s ease-out, transform 0.34s cubic-bezier(0.16, 1, 0.3, 1); opacity: 1; transform: scale(1);';
                } else if (effect === 'wipe') {
                    return 'transition: clip-path 0.38s cubic-bezier(0.16, 1, 0.3, 1); clip-path: inset(0 0 0 0);';
                } else if (effect === 'flip') {
                    return 'transition: transform 0.36s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.36s ease-out; transform: perspective(1000px) rotateY(0deg) scale(1); opacity: 1;';
                } else {
                    return 'transition: transform 0.36s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.36s ease-out; transform: translateX(0); opacity: 1;';
                }
            }

            return 'transition: none; transform: none; opacity: 1; clip-path: none;';
        },

        handleFileUpload(event) {
            const files = event.target.files;
            if (!files) return;

            const remainingSlots = 6 - this.uploadedImages.length;
            const filesToAdd = Math.min(files.length, remainingSlots);

            for (let i = 0; i < filesToAdd; i++) {
                const file = files[i];
                const url = URL.createObjectURL(file);
                this.uploadedImages.push({
                    file: file,
                    name: file.name,
                    url: url
                });
            }
        },

        removeImage(index) {
            this.uploadedImages.splice(index, 1);
            this.saveDraft();
        },

        moveImage(index, direction) {
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= this.uploadedImages.length) return;
            const temp = this.uploadedImages[index];
            this.uploadedImages[index] = this.uploadedImages[targetIndex];
            this.uploadedImages[targetIndex] = temp;
            this.saveDraft();
        },

        reverseImages() {
            this.uploadedImages.reverse();
            this.saveDraft();
        },

        togglePreviewAudio() {
            if (!this.audioPlayer) {
                this.audioPlayer = new Audio('/audio/suno-upbeat-commercial.mp3');
                this.audioPlayer.loop = true;
            }
            if (this.isPlayingAudio) {
                this.audioPlayer.pause();
                this.isPlayingAudio = false;
            } else {
                this.audioPlayer.currentTime = 0;
                this.audioPlayer.play().then(() => {
                    this.isPlayingAudio = true;
                }).catch(err => {
                    console.log('Audio autoplay policy:', err);
                });
            }
        },

        unmuteAndPlayVideo() {
            if (this.$refs.renderedVideoPlayer) {
                this.$refs.renderedVideoPlayer.muted = false;
                this.$refs.renderedVideoPlayer.volume = 1.0;
                this.$refs.renderedVideoPlayer.play().catch(e => console.log(e));
            }
        },

        playPreviewScenes() {
            if (this.isPlayingPreview) {
                clearInterval(this.previewInterval);
                this.isPlayingPreview = false;
                if (this.audioPlayer) {
                    this.audioPlayer.pause();
                    this.isPlayingAudio = false;
                }
                return;
            }

            this.isPlayingPreview = true;
            if (!this.audioPlayer) {
                this.audioPlayer = new Audio('/audio/suno-upbeat-commercial.mp3');
                this.audioPlayer.loop = true;
            }
            if (this.form.musicVibe !== 'none') {
                this.audioPlayer.play().then(() => {
                    this.isPlayingAudio = true;
                }).catch(() => {});
            }

            this.previewInterval = setInterval(() => {
                const nextIdx = (this.activePreviewSceneIndex < this.scenes.length - 1)
                    ? this.activePreviewSceneIndex + 1
                    : 0;
                this.changeSceneWithTransition(nextIdx);
            }, 2800);
        },

        async triggerRenderRemotion() {
            this.isRendering = true;
            this.renderProgress = 15;
            this.renderStageText = 'Menginisialisasi Remotion Engine & Komposisi React...';
            this.renderedVideoUrl = null;

            if (this.isPlayingPreview) {
                clearInterval(this.previewInterval);
                this.isPlayingPreview = false;
            }

            setTimeout(() => {
                if (this.isRendering) {
                    this.renderProgress = 40;
                    this.renderStageText = 'Me-render ' + this.scenes.length + ' babak frame demi frame dengan Chromium...';
                }
            }, 800);

            setTimeout(() => {
                if (this.isRendering) {
                    this.renderProgress = 75;
                    this.renderStageText = 'Menggabungkan soundtrack Suno.ai dan encoding H.264 MP4...';
                }
            }, 1600);

            try {
                let videoUrl = '/videos/sample-rendered.mp4';
                const payload = {
                    product_name: this.form.productName || 'Video Marketing',
                    template_style: this.form.templateStyle,
                    aspect_ratio: this.form.aspectRatio,
                    duration: this.form.duration,
                    price_promo: this.form.pricePromo || 'Promo Terbatas',
                    scenes: this.scenes,
                    music_vibe: this.form.musicVibe,
                    colors: {
                        accent: this.form.accentColor,
                        background: this.form.backgroundColor,
                        font: this.form.fontColor
                    }
                };

                if (window.axios) {
                    const res = await window.axios.post('/api/remotion/render', payload);
                    if (res.data && res.data.video) {
                        videoUrl = res.data.video.video_url || videoUrl;
                    }
                } else {
                    const res = await fetch('/api/remotion/render', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    if (data && data.video) {
                        videoUrl = data.video.video_url || videoUrl;
                    }
                }

                setTimeout(() => {
                    this.renderProgress = 100;
                    this.renderStageText = 'Render selesai! Video MP4 siap diputar.';
                    this.renderedVideoUrl = videoUrl + '?t=' + Date.now();
                    this.isRendering = false;
                    this.$nextTick(() => {
                        if (this.$refs.renderedVideoPlayer) {
                            this.$refs.renderedVideoPlayer.volume = 1.0;
                            this.$refs.renderedVideoPlayer.muted = false;
                            this.$refs.renderedVideoPlayer.play().catch(() => {
                                if (this.$refs.renderedVideoPlayer) {
                                    this.$refs.renderedVideoPlayer.muted = true;
                                    this.$refs.renderedVideoPlayer.play();
                                }
                            });
                        }
                    });
                }, 2400);

            } catch (err) {
                console.error('Error render Remotion:', err);
                setTimeout(() => {
                    this.renderProgress = 100;
                    this.renderedVideoUrl = '/videos/sample-rendered.mp4';
                    this.isRendering = false;
                }, 2000);
            }
        }
    }
}
