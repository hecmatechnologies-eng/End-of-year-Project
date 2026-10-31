import Alpine from 'alpinejs';

Alpine.data('tulimeDemo', () => ({
    step: 0,
    cursorX: 35,
    cursorY: 40,
    clicking: false,
    statusText: 'Farm overview: 24 active animals',
    start() {
        this.runLoop();
    },
    async runLoop() {
        const sleep = ms => new Promise(r => setTimeout(r, ms));
        while (true) {
            // Step 0: Dashboard overview
            this.step = 0;
            this.statusText = 'Farm overview: 24 active animals';
            this.cursorX = 35;
            this.cursorY = 40;
            await sleep(2200);

            // Step 1: Move to Herd tab / Add Animal button
            this.step = 1;
            this.statusText = 'Opening herd registry...';
            this.cursorX = 80;
            this.cursorY = 16;
            await sleep(1500);

            // Click Add Animal
            this.clicking = true;
            await sleep(180);
            this.clicking = false;

            // Step 2: Form dialog shows
            this.step = 2;
            this.statusText = 'Entering tag: TYLI-025 (Boer Goat)...';
            this.cursorX = 50;
            this.cursorY = 82;
            await sleep(1800);

            // Click Save
            this.clicking = true;
            await sleep(180);
            this.clicking = false;

            // Step 3: Card appears in herd
            this.step = 3;
            this.statusText = 'Verified animal TYLI-025 registered!';
            this.cursorX = 55;
            this.cursorY = 62;
            await sleep(2200);

            // Step 4: Move to marketplace
            this.step = 4;
            this.statusText = 'Switching to peer marketplace...';
            this.cursorX = 18;
            this.cursorY = 52;
            await sleep(1400);

            // Step 5: On marketplace, move to publish
            this.step = 5;
            this.statusText = 'Setting asking price: UGX 2,800,000';
            this.cursorX = 82;
            this.cursorY = 32;
            await sleep(1600);

            // Click Publish
            this.clicking = true;
            await sleep(180);
            this.clicking = false;

            // Step 6: Published!
            this.step = 6;
            this.statusText = 'Listing published to Teso buyers!';
            this.cursorX = 70;
            this.cursorY = 75;
            await sleep(3000);
        }
    }
}));

window.Alpine = Alpine;

Alpine.start();
