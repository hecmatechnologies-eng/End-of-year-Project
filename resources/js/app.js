import Alpine from 'alpinejs';

Alpine.data('tulimeDemo', () => ({
    step: 0,
    cursorX: 40,
    cursorY: 40,
    clicking: false,
    showRipple: false,
    rippleX: 0,
    rippleY: 0,
    statusText: 'Connecting to Arapai Mixed Farm...',
    dialogOpen: false,
    newRecordAdded: false,
    marketListed: false,
    sharePillShown: false,

    start() {
        this.$nextTick(() => {
            // Initial positioning
            setTimeout(() => {
                this.moveTo('#btn-add-animal', 0, 0);
                setTimeout(() => this.runLoop(), 700);
            }, 300);
        });
    },

    // 100% pixel-accurate target tracking using getBoundingClientRect
    moveTo(selector, offsetX = 0, offsetY = 0) {
        const container = this.$refs.demoScreen?.getBoundingClientRect();
        if (!container) return;
        const target = this.$refs.demoScreen.querySelector(selector);
        if (!target) return;
        const rect = target.getBoundingClientRect();
        // The top-left tip of the cursor pointer SVG targets the center + offset of target
        this.cursorX = Math.round(rect.left - container.left + (rect.width / 2) + offsetX);
        this.cursorY = Math.round(rect.top - container.top + (rect.height / 2) + offsetY);
    },

    async triggerClick(selector, offsetX = 0, offsetY = 0) {
        this.moveTo(selector, offsetX, offsetY);
        await this.sleep(650);
        // Position ripple at cursor tip
        this.rippleX = this.cursorX;
        this.rippleY = this.cursorY;
        this.clicking = true;
        this.showRipple = true;
        setTimeout(() => { this.showRipple = false; }, 450);
        await this.sleep(160);
        this.clicking = false;
    },

    sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    },

    async runLoop() {
        while (true) {
            // Phase 0: Reset to clean database view
            this.step = 0;
            this.dialogOpen = false;
            this.newRecordAdded = false;
            this.marketListed = false;
            this.sharePillShown = false;
            this.statusText = 'Arapai Farm DB: 24 active livestock records';
            await this.sleep(1400);

            // Phase 1: Move to and click "+ Add Animal" button
            this.statusText = 'Navigating to register new animal...';
            await this.triggerClick('#btn-add-animal');

            // Phase 2: Notion-style Slide-over Property Editor opens
            this.dialogOpen = true;
            this.step = 1;
            this.statusText = 'Filling record: Tag TYLI-089 (Friesian Heifer)...';
            await this.sleep(1200);

            // Move to and click "Save & Sync Record"
            await this.triggerClick('#btn-save-record');

            // Phase 3: Modal closes, new row inserted with flash
            this.dialogOpen = false;
            this.newRecordAdded = true;
            this.step = 2;
            this.statusText = 'Tag TYLI-089 registered with verified health log!';
            await this.sleep(1100);

            // Phase 4: Move cursor to "List on Market" action button on the newly inserted row
            this.statusText = 'Clicking marketplace publishing toggle...';
            await this.triggerClick('#btn-toggle-market');

            // Phase 5: Switch flips to live, asking price appears
            this.marketListed = true;
            this.step = 3;
            this.statusText = 'Published to Teso marketplace: UGX 3,200,000!';
            await this.sleep(1400);

            // Phase 6: Move to "Share Listing" action
            this.statusText = 'Generating direct buyer inquiry link...';
            await this.triggerClick('#btn-share-record');
            this.sharePillShown = true;
            this.step = 4;
            this.statusText = 'Verified QR & WhatsApp link shared with buyers!';
            await this.sleep(2600);

            // Rest briefly before repeating
            this.statusText = 'Synchronized. Restarting recording...';
            await this.sleep(1500);
        }
    }
}));

window.Alpine = Alpine;

Alpine.start();
