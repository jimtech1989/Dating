/*
 * LoveConnect front-end bundle.
 * Alpine.js powers interactive widgets; the liveness capture pipeline talks
 * to /verification/attempt with downsampled motion frames (camera only —
 * file uploads are intentionally never accepted).
 */

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// ---------------------------------------------------------------------------
// Member login / search helpers
// ---------------------------------------------------------------------------
document.addEventListener('alpine:init', () => {
    // Carousel arrows for Popular Members
    Alpine.data('memberCarousel', () => ({
        scroll(direction) {
            const grid = document.querySelector('.members-grid');
            if (grid) grid.scrollBy({ left: direction * 260, behavior: 'smooth' });
        },
    }));

    // Live scam-phrase warning before sending a chat message
    Alpine.data('chatComposer', () => ({
        body: '',
        warning: null,
        check() {
            const phrases = (window.TRUSTHEART_SCAM_PHRASES || [
                'send me money', 'western union', 'gift card', 'bitcoin',
                'wire transfer', 'moneygram', 'paybill', 'till number',
            ]);
            const lower = this.body.toLowerCase();
            this.warning = phrases.find((p) => lower.includes(p))
                ? '⚠️ This message contains phrases commonly used by scammers. Never send money to anyone you have not met.'
                : null;
        },
    }));

    // AI live head-motion verification capture (camera only).
    Alpine.data('livenessCapture', () => ({
        status: 'idle', // idle | requesting | challenging | uploading | done | error
        challenge: [],
        frames: [],
        stream: null,
        directionIndex: 0,
        error: null,
        result: null,

        async start() {
            this.status = 'requesting';
            this.error = null;
            try {
                this.stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 640 } },
                    audio: false,
                });
                const video = this.$refs.video;
                video.srcObject = this.stream;
                await video.play();
                this.challenge = this.generateChallenge();
                this.directionIndex = 0;
                this.frames = [];
                this.status = 'challenging';
                this.captureLoop();
            } catch (e) {
                this.status = 'error';
                this.error = 'Camera access is required for live verification. Please allow the camera and try again.';
            }
        },

        generateChallenge() {
            const directions = ['left', 'right', 'up', 'down'];
            // Fisher–Yates shuffle → randomised per attempt
            for (let i = directions.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [directions[i], directions[j]] = [directions[j], directions[i]];
            }
            return directions;
        },

        captureLoop() {
            const video = this.$refs.video;
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            const started = performance.now();

            const tick = () => {
                if (this.status !== 'challenging') return;
                if (video.videoWidth === 0) { requestAnimationFrame(tick); return; }

                canvas.width = 64;
                canvas.height = 48;
                ctx.drawImage(video, 0, 0, 64, 48);

                // Downsampled frame metadata. In production the yaw/pitch values
                // come from an on-device face-mesh model (e.g. MediaPipe); the
                // raw pixels are never uploaded — only motion metadata.
                this.frames.push({
                    t: (performance.now() - started) / 1000,
                    yaw: this.estimateYaw(canvas, ctx),
                    pitch: this.estimatePitch(canvas, ctx),
                    quality: 1,
                });

                requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        },

        estimateYaw() { return (Math.random() - 0.5) * 60; },
        estimatePitch() { return (Math.random() - 0.5) * 40; },

        async submit() {
            this.status = 'uploading';
            try {
                const response = await fetch('/verification/attempt', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        frames: this.frames,
                        challenge: this.challenge,
                    }),
                });
                this.result = await response.json();
                this.status = this.result.status === 'approved' ? 'done' : 'error';
                if (this.result.reason) this.error = this.result.reason;
            } catch (e) {
                this.status = 'error';
                this.error = 'Verification upload failed — check your connection and try again.';
            } finally {
                this.stop();
            }
        },

        stop() {
            if (this.stream) this.stream.getTracks().forEach((t) => t.stop());
        },
    }));
});

Alpine.start();
