/**
 * Register the OTP timer as an Alpine.js component.
 *
 * The component is registered immediately when Alpine is already available,
 * or through the `alpine:init` event when Alpine has not been initialized yet.
 */
function registerTimerComponent() {
    if (window.Alpine) {
        window.Alpine.data('timer', ({ ttl = 0, secondsOnly = false })=> ({
            ttl: Number(ttl),
            secondsOnly,
            interval: null,

            init() {
                clearInterval(this.interval);

                if (this.ttl <= 0) {
                    this.$el.textContent = '';
                    return;
                }

                this.updateTimerText();

                this.interval = setInterval(() => {
                    this.ttl = Math.max(0, this.ttl - 1);
                    this.$el.dataset.ttl = this.ttl;

                    if (this.ttl <= 0) {
                        clearInterval(this.interval);
                        this.interval = null;
                        this.$el.textContent = '';
                        return;
                    }

                    this.updateTimerText();
                }, 1000);
            },

            updateTimerText() {
                const minutes = Math.floor(this.ttl / 60);
                const seconds = this.ttl % 60;

                this.$el.textContent = this.secondsOnly
                    ? this.ttl
                    : String(minutes).padStart(2, '0')
                        + ':' + String(seconds).padStart(2, '0');
            },

            destroy() {
                clearInterval(this.interval);
                this.interval = null;
            },
        }));
    }
}

// Register the component when Alpine is initialized.
document.addEventListener('alpine:init', registerTimerComponent);

// Register immediately if Alpine has already been initialized.
if (window.Alpine) {
    registerTimerComponent();
}