<x-filament::page>
    <div 
        x-data="{
            clips: @entangle('clips'),
            imageSrc: '{{ asset('storage/' . $record->image_path) }}',
            isDrawing: false,
            startX: 0,
            startY: 0,
            tempClip: null,
            imgWidth: 0,
            imgHeight: 0,

            init() {
                const img = this.$refs.sourceImage;
                
                const setDims = () => {
                    if (img.naturalWidth) {
                        this.imgWidth = img.naturalWidth;
                        this.imgHeight = img.naturalHeight;
                    }
                };

                if (img.complete) {
                    setDims();
                }
                
                img.addEventListener('load', setDims);
                // Also poll just in case
                const interval = setInterval(() => {
                    if (img.naturalWidth && this.imgWidth === 0) {
                        setDims();
                        clearInterval(interval);
                    }
                }, 100);
            },

            startDraw(e) {
                if (e.target.closest('.clip-box')) return; // Don't start drawing if clicking on existing clip
                
                const rect = this.$refs.container.getBoundingClientRect();
                this.startX = e.clientX - rect.left;
                this.startY = e.clientY - rect.top;
                this.isDrawing = true;
                this.tempClip = { x: this.startX, y: this.startY, width: 0, height: 0 };
            },

            drawing(e) {
                if (!this.isDrawing) return;
                
                const rect = this.$refs.container.getBoundingClientRect();
                const currentX = e.clientX - rect.left;
                const currentY = e.clientY - rect.top;

                const width = currentX - this.startX;
                const height = currentY - this.startY;

                this.tempClip = {
                    x: width > 0 ? this.startX : this.startX + width,
                    y: height > 0 ? this.startY : this.startY + height,
                    width: Math.abs(width),
                    height: Math.abs(height)
                };
            },

            endDraw() {
                if (!this.isDrawing) return;
                this.isDrawing = false;
                
                if (this.tempClip.width > 10 && this.tempClip.height > 10) {
                    // Add new clip (scale to original image size if displayed size differs)
                    // Currently assuming 1:1 display for simplicity or CSS scaling
                    // Ideally we should store percentage or generic coords. 
                    // Let's assume we store actual pixels matching the displayed image if strictly mapped.
                    // But usually image is responsive. We need to normalize.
                    
                    // For now, let's assume the editor scrolls and shows full size or we handle scaling.
                    // Let's store coords relative to the *natural* size.
                    
                    const displayedWidth = this.$refs.sourceImage.clientWidth;
                    
                    if (displayedWidth > 0 && this.imgWidth > 0) {
                        const scale = this.imgWidth / displayedWidth;

                        this.clips.push({
                            x: Math.round(this.tempClip.x * scale),
                            y: Math.round(this.tempClip.y * scale),
                            width: Math.round(this.tempClip.width * scale),
                            height: Math.round(this.tempClip.height * scale),
                        });
                    } else {
                        // Fallback if image not loaded or width 0
                        console.error('Image dimensions not ready');
                    }
                }
                this.tempClip = null;
            },

            removeClip(index) {
                this.clips.splice(index, 1);
            },
            
            save() {
                this.$wire.saveClips(this.clips);
            }
        }"
        class="w-full relative overflow-auto border border-gray-300 rounded-lg select-none"
        style="max-height: 80vh;"
    >
        <div class="sticky top-0 z-50 bg-white p-2 border-b flex justify-between items-center shadow-sm">
            <h2 class="text-lg font-bold">Draw Artice Clips</h2>
            <div class="space-x-2">
                 <x-filament::button color="secondary" @click="save">
                    Save Changes
                </x-filament::button>
            </div>
        </div>

        <div 
            x-ref="container"
            class="relative inline-block cursor-crosshair"
            @mousedown="startDraw"
            @mousemove="drawing"
            @mouseup="endDraw"
        >
            <img 
                x-ref="sourceImage"
                :src="imageSrc" 
                class="w-full pointer-events-none"
                alt="Page"
            >

            <!-- Existing Clips -->
            <template x-for="(clip, index) in clips" :key="index">
                <div 
                    class="clip-box absolute border-2 border-blue-500 bg-blue-500/20 group hover:bg-blue-500/30 transition-colors"
                    :style="`
                        left: ${clip.x * ($refs.sourceImage.clientWidth / imgWidth)}px; 
                        top: ${clip.y * ($refs.sourceImage.clientWidth / imgWidth)}px; 
                        width: ${clip.width * ($refs.sourceImage.clientWidth / imgWidth)}px; 
                        height: ${clip.height * ($refs.sourceImage.clientWidth / imgWidth)}px;
                    `"
                >
                    <button 
                        @click.stop="removeClip(index)"
                        class="absolute -top-3 -right-3 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity transform hover:scale-110"
                        title="Remove Clip"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    
                    <!-- Resize handles could be added here -->
                </div>
            </template>

            <!-- Temporary Drawing Clip -->
            <template x-if="tempClip">
                <div 
                    class="absolute border-2 border-green-500 bg-green-500/20 pointer-events-none"
                    :style="`left: ${tempClip.x}px; top: ${tempClip.y}px; width: ${tempClip.width}px; height: ${tempClip.height}px;`"
                ></div>
            </template>

        </div>
    </div>
</x-filament::page>
