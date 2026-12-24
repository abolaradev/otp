document.addEventListener('alpine:init',()=>{
    Alpine.data('timer',()=>({
        
    }))
});

// document.addEventListener('alpine:init', () => {
//     Alpine.data('timer', ({ ttl }) => ({
//         // Initial countdown duration.
//         ttl: Number(ttl),

//         // Display only seconds instead of minutes and seconds.
//         secondsOnly: false,

//         // Interval reference used to manage the countdown.
//         interval: null,

//         /**
//          * Initialize the timer component.
//          */
//         init() {
//             this.secondsOnly = this.$el.hasAttribute('secondsOnly');

//             this.startTimer();
//         },

//         /**
//          * Start or restart the countdown timer.
//          */
//         startTimer() {
//             clearInterval(this.interval);

//             this.interval = setInterval(() => {
//                 if (this.ttl <= 0) {
//                     this.stopTimer();
//                     this.$el.textContent = '';
//                     return;
//                 }

//                 this.updateTimerText();
//                 this.ttl--;
//             }, 1000);
//         },

//         /**
//          * Stop the countdown timer and clear its interval.
//          */
//         stopTimer() {
//             clearInterval(this.interval);
//             this.interval = null;
//         },

//         /**
//          * Update the timer display based on the remaining time.
//          */
//         updateTimerText() {
//             const minutes = Math.floor(this.ttl / 60);
//             const seconds = this.ttl % 60;

//             this.$el.textContent = this.secondsOnly
//                 ? this.ttl
//                 : String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
//         },

//         /**
//          * Clean up the timer when the component is destroyed.
//          */
//         destroy() {
//             this.stopTimer();
//         }
//     }));
// });