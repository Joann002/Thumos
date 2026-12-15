import { ref, onMounted, onUnmounted } from 'vue';

export function useSwipe(target, options = {}) {
    const {
        threshold = 50,
        onSwipeLeft = null,
        onSwipeRight = null,
        onSwipeUp = null,
        onSwipeDown = null,
    } = options;

    const startX = ref(0);
    const startY = ref(0);
    const endX = ref(0);
    const endY = ref(0);
    const isSwiping = ref(false);

    const handleTouchStart = (e) => {
        startX.value = e.touches[0].clientX;
        startY.value = e.touches[0].clientY;
        isSwiping.value = true;
    };

    const handleTouchMove = (e) => {
        if (!isSwiping.value) return;
        
        endX.value = e.touches[0].clientX;
        endY.value = e.touches[0].clientY;
    };

    const handleTouchEnd = () => {
        if (!isSwiping.value) return;

        const diffX = endX.value - startX.value;
        const diffY = endY.value - startY.value;

        // Determine swipe direction
        if (Math.abs(diffX) > Math.abs(diffY)) {
            // Horizontal swipe
            if (Math.abs(diffX) > threshold) {
                if (diffX > 0 && onSwipeRight) {
                    onSwipeRight();
                } else if (diffX < 0 && onSwipeLeft) {
                    onSwipeLeft();
                }
            }
        } else {
            // Vertical swipe
            if (Math.abs(diffY) > threshold) {
                if (diffY > 0 && onSwipeDown) {
                    onSwipeDown();
                } else if (diffY < 0 && onSwipeUp) {
                    onSwipeUp();
                }
            }
        }

        isSwiping.value = false;
    };

    onMounted(() => {
        if (!target.value) return;

        target.value.addEventListener('touchstart', handleTouchStart);
        target.value.addEventListener('touchmove', handleTouchMove);
        target.value.addEventListener('touchend', handleTouchEnd);
    });

    onUnmounted(() => {
        if (!target.value) return;

        target.value.removeEventListener('touchstart', handleTouchStart);
        target.value.removeEventListener('touchmove', handleTouchMove);
        target.value.removeEventListener('touchend', handleTouchEnd);
    });

    return {
        isSwiping,
    };
}
