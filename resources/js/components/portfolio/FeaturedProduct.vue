<script setup>
import { computed, ref } from 'vue';
import UiIcon from './UiIcon.vue';
import { useLang } from '../../composables/useLang';

const props = defineProps({
    project: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['open']);

const { t, pick } = useLang();

const active = ref(0);
const slides = computed(() => props.project.showcase?.slides ?? []);
const slide = computed(() => slides.value[active.value] ?? null);
const screen = computed(() => (slide.value ? pick(slide.value.image) : pick(props.project.image)));
const phone = computed(() => pick(props.project.showcase?.phone));

// The panel wears the product's own colour, so it reads as the product rather than as another card.
const tint = computed(() => ({ '--pc': props.project.brandColor || 'var(--accent)' }));
const domain = computed(() => (props.project.projectUrl ?? '').replace(/^https?:\/\//, '').replace(/\/$/, ''));
// The part before the separator is the product name; the rest says what it is.
const name = computed(() => t(props.project.title).split(/[؛:]/)[0].trim());
const summary = computed(() => t(props.project.text).split(/\n\s*\n/)[0]);
</script>

<template>
    <article class="product" :style="tint">
        <div class="product__head">
            <div class="flex flex-col items-start gap-4">
                <p class="product__owner">{{ t({ fa: 'محصول خودم', en: 'My own product' }) }}</p>
                <h3 class="heading text-[clamp(2rem,4.4vw,3.5rem)]">{{ name }}</h3>
                <p class="product__muted max-w-[62ch]">{{ summary }}</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a
                    v-if="project.projectUrl"
                    :href="project.projectUrl"
                    target="_blank"
                    rel="noopener"
                    class="product__button product__button--solid"
                >
                    <span dir="ltr">{{ domain }}</span>
                    <UiIcon name="externalLink" />
                </a>
                <a :href="`/portfolio/${project.slug}`" class="product__button" @click.prevent="emit('open', project.slug)">
                    {{ t({ fa: 'داستان پروژه', en: 'Read the story' }) }}
                </a>
            </div>
        </div>

        <div v-if="slides.length" class="product__tabs" role="group" :aria-label="t({ fa: 'امکانات', en: 'Features' })">
            <button
                v-for="(item, index) in slides"
                :key="index"
                type="button"
                class="product__tab"
                :aria-pressed="index === active"
                @click="active = index"
            >
                {{ t(item.title) }}
            </button>
        </div>
        <p v-if="slide" class="product__muted min-h-[3.5rem] px-6 pt-3 sm:px-12" aria-live="polite">{{ t(slide.text) }}</p>

        <div class="product__stage">
            <div class="product__window">
                <div class="product__bar" dir="ltr"><i></i><i></i><i></i><span>{{ domain }}</span></div>
                <Transition name="product-fade" mode="out-in">
                    <img :key="screen" :src="screen" :alt="`${name} — ${t(slide?.title)}`" loading="lazy" class="product__shot" />
                </Transition>
            </div>
            <img v-if="phone" :src="phone" alt="" loading="lazy" class="product__phone" />
        </div>

        <ul v-if="project.tags?.length" class="flex flex-wrap gap-2 px-6 py-6 sm:px-12" dir="ltr">
            <li v-for="tag in project.tags" :key="tag" class="product__tag">{{ tag }}</li>
        </ul>
    </article>
</template>

<style scoped>
/* Dark in both themes: the product's screenshots are dark, and the panel is their frame. */
.product {
    overflow: hidden;
    border: 1px solid color-mix(in srgb, var(--pc) 45%, transparent);
    border-radius: 1.75rem;
    background:
        radial-gradient(70% 55% at 50% 72%, color-mix(in srgb, var(--pc) 42%, transparent), transparent 70%),
        color-mix(in srgb, var(--pc) 9%, #0d0e1a);
    color: #f3f4fb;
}

.product__head {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1.75rem;
    padding: clamp(1.5rem, 4vw, 3rem);
    padding-bottom: 2rem;
}

.product__muted {
    color: #b9bbd3;
}

.product__owner {
    border-radius: 999px;
    background: var(--pc);
    padding: 0.375rem 0.875rem;
    color: #fff;
    font-size: 0.875rem;
    font-weight: 700;
}

.product__button {
    display: inline-flex;
    min-height: 3rem;
    align-items: center;
    gap: 0.625rem;
    padding-inline: 1.5rem;
    border: 1px solid rgb(255 255 255 / 24%);
    border-radius: 999px;
    font-weight: 600;
    transition: border-color 0.2s, background-color 0.2s;
}

.product__button:hover {
    border-color: #fff;
}

.product__button--solid {
    border-color: #f3f4fb;
    background: #f3f4fb;
    color: #0d0e1a;
}

.product__button--solid:hover {
    background: #fff;
}

.product__tabs {
    display: flex;
    gap: 0.5rem;
    overflow-x: auto;
    padding-inline: clamp(1.5rem, 4vw, 3rem);
    scrollbar-width: none;
}

.product__tab {
    flex: 0 0 auto;
    min-height: 2.75rem;
    padding-inline: 1.125rem;
    border-radius: 0.75rem;
    background: rgb(255 255 255 / 6%);
    color: #d3d5ea;
    font-size: 0.9375rem;
    font-weight: 500;
}

.product__tab:hover {
    background: rgb(255 255 255 / 12%);
}

.product__tab[aria-pressed="true"] {
    background: var(--pc);
    color: #fff;
    font-weight: 700;
}

.product__button:focus-visible,
.product__tab:focus-visible {
    outline: 2px solid #fff;
    outline-offset: -3px;
}

.product__stage {
    position: relative;
    margin: 0.75rem clamp(0.75rem, 4vw, 3rem) 0;
}

.product__window {
    overflow: hidden;
    border: 1px solid rgb(255 255 255 / 16%);
    border-radius: 1rem;
    background: #2b2c40;
    box-shadow: 0 40px 70px -40px rgb(0 0 0 / 90%);
}

.product__bar {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.625rem 0.875rem;
    background: #1a1b2b;
}

.product__bar i {
    width: 0.5rem;
    height: 0.5rem;
    border-radius: 50%;
    background: rgb(255 255 255 / 22%);
}

.product__bar span {
    margin-inline: auto;
    color: #a9abc4;
    font-size: 0.75rem;
}

.product__shot {
    display: block;
    width: 100%;
    aspect-ratio: 16 / 9;
    object-fit: cover;
    object-position: top;
}

.product__phone {
    position: absolute;
    inset-inline-end: -0.25rem;
    bottom: -1rem;
    width: 17%;
    min-width: 5rem;
    border: 5px solid #07070d;
    border-radius: 1.5rem;
    box-shadow: 0 30px 50px -20px rgb(0 0 0 / 90%);
}

.product__tag {
    border: 1px solid rgb(255 255 255 / 14%);
    border-radius: 0.625rem;
    padding: 0.25rem 0.75rem;
    color: #b9bbd3;
    font-family: var(--font-mono, monospace);
    font-size: 0.8125rem;
}

.product-fade-enter-active,
.product-fade-leave-active {
    transition: opacity 0.15s;
}

.product-fade-enter-from,
.product-fade-leave-to {
    opacity: 0;
}

@media (prefers-reduced-motion: reduce) {
    .product-fade-enter-active,
    .product-fade-leave-active {
        transition: none;
    }
}
</style>
