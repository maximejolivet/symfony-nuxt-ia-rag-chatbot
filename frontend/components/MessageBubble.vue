<template>
  <div :class="[
    'flex gap-2',
    plain && !isUser ? 'items-start' : 'items-end',
    isUser ? 'justify-end' : 'justify-start',
    wrapperMargin,
  ]">
    <NuxtImg v-if="!isUser" src="/maximejolivet.jpg" alt="Maxime" width="36" height="36" format="webp"
      :class="[plain ? 'mt-0.5' : 'mb-1', 'h-7 w-7 shrink-0 rounded-full object-cover sm:h-9 sm:w-9']" />
    <div :class="bubbleClass">
      <div v-if="isTyping" class="flex gap-1.5 py-1.5">
        <span class="h-1.5 w-1.5 animate-pulse-dot rounded-full bg-current motion-reduce:animate-none" />
        <span class="h-1.5 w-1.5 animate-pulse-dot rounded-full bg-current motion-reduce:animate-none"
          style="animation-delay: 0.15s" />
        <span class="h-1.5 w-1.5 animate-pulse-dot rounded-full bg-current motion-reduce:animate-none"
          style="animation-delay: 0.3s" />
      </div>
      <div v-else
        class="prose prose-sm max-w-none [--tw-prose-bullets:var(--color-muted-foreground)] [--tw-prose-counters:var(--color-muted-foreground)] prose-pre:pt-12 sm:prose-pre:pt-4 sm:prose-pre:pr-12 text-inherit text-[15px] leading-[1.65] prose-headings:font-sans prose-headings:font-semibold prose-headings:text-inherit prose-p:my-1 prose-p:text-inherit prose-strong:text-inherit prose-a:text-inherit prose-a:underline prose-a:decoration-dotted prose-a:underline-offset-2 prose-code:font-mono prose-code:text-inherit prose-pre:rounded-2xl prose-pre:bg-panel prose-pre:font-mono prose-pre:text-panel-foreground prose-table:my-2 prose-pre:my-2 prose-ul:my-1 prose-ol:my-1"
        v-html="formattedContent" @click="onContentClick" />
      <span v-if="isStreaming && !isTyping"
        class="animate-blink -mb-0.5 ml-0.5 inline-block h-3.5 w-[2px] bg-current align-middle motion-reduce:animate-none"
        aria-hidden="true" />
      <LinkPreviewCard v-for="link in previewLinks" :key="link" :url="link" />
      <div class="mt-1 flex flex-wrap items-center gap-x-0.5 sm:gap-2">
        <p :class="['font-mono text-[11px]', isUser ? 'text-primary-foreground/85' : 'text-muted-foreground']">
          {{ formattedTime }}
        </p>
        <button v-if="!isUser && !isTyping && speechSupported" type="button" :aria-pressed="isSpeaking"
          :title="isSpeaking ? $t('messageBubble.speakStop') : $t('messageBubble.speakStart')"
          class="flex h-9 w-9 items-center justify-center rounded-full sm:h-6 sm:w-6 text-muted-foreground transition-all hover:text-accent-ink sm:opacity-0 sm:group-hover:opacity-100 sm:group-focus-within:opacity-100"
          @click="$emit('speak', message.id, message.content)">
          <svg v-if="!isSpeaking" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M11 5L6 9H2v6h4l5 4V5zM19.07 4.93a10 10 0 010 14.14M15.54 8.46a5 5 0 010 7.07" />
          </svg>
          <svg v-else class="h-3.5 w-3.5 animate-pulse-dot motion-reduce:animate-none" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M11 5L6 9H2v6h4l5 4V5zM17 9l4 6m0-6l-4 6" />
          </svg>
        </button>
        <button v-if="!isUser && !isTyping" type="button"
          :title="copied ? $t('messageBubble.copied') : $t('messageBubble.copy')" :class="[
            'flex h-9 w-9 items-center justify-center rounded-full sm:h-6 sm:w-6 text-muted-foreground transition-all hover:text-accent-ink sm:opacity-0 sm:group-hover:opacity-100 sm:group-focus-within:opacity-100',
            copied ? 'sm:opacity-100' : '',
          ]" @click="copyToClipboard">
          <svg v-if="!copied" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
          </svg>
          <svg v-else class="h-3.5 w-3.5 text-accent-ink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </button>
        <span class="sr-only" role="status">{{ copied ? $t('messageBubble.copied') : '' }}</span>
        <button v-if="!isUser && !isTyping" type="button" :aria-pressed="message.feedback === 'positive'"
          :title="$t('messageBubble.feedbackPositive')" :aria-label="$t('messageBubble.feedbackPositive')" :class="[
            'flex h-9 w-9 items-center justify-center rounded-full sm:h-6 sm:w-6 text-xs leading-none opacity-70 transition-all hover:opacity-100 sm:opacity-0 sm:group-hover:opacity-70 sm:group-focus-within:opacity-70',
            message.feedback === 'positive' ? 'bg-accent/10 opacity-100 sm:opacity-100' : '',
          ]" @click="
            $emit('feedback', message.id, message.feedback === 'positive' ? null : 'positive')
            ">
          👍
        </button>
        <button v-if="!isUser && !isTyping" type="button" :aria-pressed="message.feedback === 'negative'"
          :title="$t('messageBubble.feedbackNegative')" :aria-label="$t('messageBubble.feedbackNegative')" :class="[
            'flex h-9 w-9 items-center justify-center rounded-full sm:h-6 sm:w-6 text-xs leading-none opacity-70 transition-all hover:opacity-100 sm:opacity-0 sm:group-hover:opacity-70 sm:group-focus-within:opacity-70',
            message.feedback === 'negative' ? 'bg-destructive/10 opacity-100 sm:opacity-100' : '',
          ]" @click="
            $emit('feedback', message.id, message.feedback === 'negative' ? null : 'negative')
            ">
          👎
        </button>
        <button v-if="!isUser && !isTyping && isLast" type="button" :title="$t('messageBubble.regenerate')"
          class="flex h-9 w-9 items-center justify-center rounded-full sm:h-6 sm:w-6 text-muted-foreground transition-all hover:text-accent-ink sm:opacity-0 sm:group-hover:opacity-100 sm:group-focus-within:opacity-100"
          @click="$emit('regenerate')">
          <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
        </button>
      </div>
      <p v-if="debugMode && message.tokenUsage" class="mt-1.5 font-mono text-[10px] text-muted-foreground"
        :title="$t('messageBubble.debugModeHint')">
        🔧 {{ message.tokenUsage.total_tokens }} tokens ({{ message.tokenUsage.prompt_tokens }}↑/{{
          message.tokenUsage.completion_tokens
        }}↓) · {{ message.tokenUsage.provider }}/{{ message.tokenUsage.model }}
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { marked } from 'marked';
import DOMPurify from 'isomorphic-dompurify';
import type { Message } from '../types/index';

interface Props {
  message: Message;
  isSpeaking?: boolean;
  isLast?: boolean;
  isStreaming?: boolean;
  // True when the previous message in the thread is from the same role --
  // tightens the gap above this bubble (see the wrapper div's class) so a
  // rapid-fire run of same-sender messages reads as one group, not N
  // separately-spaced bubbles.
  isGrouped?: boolean;
  // Chatbot.vue passes this for the full-page /chat variant only (its
  // "Studio" layout, see the <aside> identity panel there): drops the
  // assistant bubble's card background/shadow for a plain avatar+text read,
  // and swaps the user bubble's text color from the widget's hardcoded
  // white to the accent-foreground token (always ink -- see main.css) to
  // match. The widget keeps its original bubble-both-ways look untouched.
  plain?: boolean;
}

const props = defineProps<Props>();
const emit = defineEmits<{
  speak: [id: string, content: string];
  feedback: [id: string, feedback: 'positive' | 'negative' | null];
  regenerate: [];
}>();

const { isSupported: speechSupported } = useSpeechSynthesis();
const debugMode = useDebugMode();
const { t } = useI18n();

// Raw markdown, not the rendered plain text -- preserves formatting if
// pasted somewhere else that also understands markdown.
const copied = ref(false);
let copiedTimeout: ReturnType<typeof setTimeout> | null = null;

const copyToClipboard = async () => {
  try {
    await navigator.clipboard.writeText(props.message.content);
  } catch {
    // Clipboard API unavailable or permission denied -- no-op, the button
    // simply doesn't show the "copied" feedback.
    return;
  }
  copied.value = true;
  if (copiedTimeout) clearTimeout(copiedTimeout);
  copiedTimeout = setTimeout(() => {
    copied.value = false;
  }, 1500);
};

onBeforeUnmount(() => {
  if (copiedTimeout) clearTimeout(copiedTimeout);
});

const isUser = computed(() => props.message.role === 'user');
const isTyping = computed(() => props.message.isTyping);
// The user bubble is a fixed hex, not the --primary/--foreground tokens, so
// it stays put across light/dark (paired with a fixed white text to match) --
// it already reads fine against both --background values. The assistant
// bubble instead follows --card/--card-foreground: it used to be a fixed
// white too, which left it stranded as a bright white box on a dark panel
// once dark mode landed.
const bubbleClass = computed(() => [
  'group max-w-[80%] px-4 py-2.5',
  isUser.value
    ? 'rounded-3xl rounded-br-md bg-primary text-primary-foreground'
    : 'rounded-3xl rounded-bl-md border border-border bg-card text-card-foreground',
]);
const wrapperMargin = computed(() => (props.isGrouped ? 'mb-1' : 'mb-3'));
const formattedTime = computed(() =>
  props.message.timestamp.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }),
);

// Le LLM répond régulièrement en Markdown complet (tableaux, listes,
// titres, gras...), pas juste du **gras** occasionnel -- marked le parse
// (GFM activé par défaut : tableaux, listes à puces, etc.) puis DOMPurify
// assainit le HTML avant l'injection via v-html, le contenu venant d'une
// source non fiable (LLM/RAG sur des documents uploadés).
//
// Bouton "copier" par bloc de code : le rendu passe par v-html, donc pas de
// gestionnaire Vue possible sur le bouton lui-même (DOMPurify retire de
// toute façon les attributs on*) -- on garde le rendu par défaut de chaque
// bloc (échappement HTML correct, géré par marked) et on l'enveloppe d'un
// bouton, lu au clic par délégation d'événement (@click sur le conteneur
// v-html, voir onContentClick) plutôt que par un data-attribute : le texte
// exact du bloc est déjà dans le DOM une fois rendu, pas besoin de le
// dupliquer/encoder.
const defaultRenderer = new marked.Renderer();
const renderer = new marked.Renderer();
renderer.code = (token) => {
  const codeHtml = defaultRenderer.code(token);

  return `<div class="code-block-wrapper relative group/code">${codeHtml}<button type="button" class="code-copy-button absolute right-1 top-1 flex h-11 w-11 sm:right-2 sm:top-2 sm:h-8 sm:w-8 items-center justify-center rounded-md bg-white/10 text-slate-300 opacity-100 backdrop-blur-xs transition-opacity hover:bg-white/20 hover:text-white sm:opacity-0 sm:group-hover/code:opacity-100" aria-label="${t('messageBubble.copyCode')}"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg></button></div>`;
};

// A wide table (more columns than the bubble's max-w-[80%] fits) would
// otherwise overflow the bubble outright -- `display: block` on <table>
// itself would break the table layout algorithm, so this wraps the
// already-rendered <table> in a scrolling <div> instead, same
// wrap-the-default-output technique as the code renderer above. Unlike
// code(), table() renders inline markdown inside each cell (bold, links...)
// via `this.parser.parseInline()` -- `defaultRenderer.parser` is only ever
// set by marked's own Parser on the renderer it's actually using (`renderer`
// below), never on this standalone instance, so it has to be copied over
// by hand or every table crashes with "Cannot read properties of
// undefined (reading 'parseInline')".
renderer.table = (token) => {
  defaultRenderer.parser = renderer.parser;
  const tableHtml = defaultRenderer.table(token);

  return `<div class="overflow-x-auto">${tableHtml}</div>`;
};

marked.setOptions({ gfm: true, breaks: true, renderer });

// Real typewriter reveal: real token deltas (see useChatbot.ts) can arrive in
// uneven bursts -- a whole word, sometimes several at once -- which reads as
// jumpy rather than "typed". While streaming, `displayedContent` catches up
// to the true `message.content` at a fixed pace instead of jumping straight
// to it each time, decoupling the visual reveal from network/token timing.
// Markdown is parsed from this lagging snapshot below; once streaming ends
// it snaps to the full text immediately so nothing is left trailing behind.
const TYPEWRITER_CHARS_PER_TICK = 3;
const TYPEWRITER_TICK_MS = 20;

const displayedContent = ref(props.message.content);
let typewriterTimer: ReturnType<typeof setInterval> | null = null;

const stopTypewriter = () => {
  if (typewriterTimer) clearInterval(typewriterTimer);
  typewriterTimer = null;
};

const startTypewriter = () => {
  if (typewriterTimer) return;
  typewriterTimer = setInterval(() => {
    const target = props.message.content;
    if (displayedContent.value.length >= target.length) {
      stopTypewriter();
      return;
    }
    displayedContent.value = target.slice(
      0,
      displayedContent.value.length + TYPEWRITER_CHARS_PER_TICK,
    );
  }, TYPEWRITER_TICK_MS);
};

watch(
  () => props.message.content,
  () => {
    if (props.isStreaming) {
      startTypewriter();
    } else {
      // Not streaming (restored history, a snap on isStreaming turning off
      // below, ...) -- show the full content immediately, no artificial lag.
      stopTypewriter();
      displayedContent.value = props.message.content;
    }
  },
);

watch(
  () => props.isStreaming,
  (streaming) => {
    if (streaming) return;
    stopTypewriter();
    displayedContent.value = props.message.content;
  },
);

onBeforeUnmount(stopTypewriter);

const formattedContent = computed(() =>
  DOMPurify.sanitize(marked.parse(displayedContent.value, { async: false }) as string),
);

// Link preview cards (LinkPreviewCard.vue): a plain regex over the already
// sanitized HTML string, not a DOM parser -- this computed can run
// server-side too, where `document`/`DOMParser` aren't available. Capped
// at 3 and skipped entirely while streaming: a URL isn't necessarily
// complete yet mid-stream, and fetching a preview for a link that's still
// growing character by character would be wasted (or wrong) work.
const MAX_PREVIEW_LINKS = 3;

const previewLinks = computed(() => {
  if (props.isStreaming) return [];

  const hrefs = new Set<string>();
  const hrefPattern = /<a\s[^>]*href=["']([^"']+)["']/gi;
  let match: RegExpExecArray | null;
  while ((match = hrefPattern.exec(formattedContent.value)) && hrefs.size < MAX_PREVIEW_LINKS) {
    if (/^https?:\/\//i.test(match[1])) hrefs.add(match[1]);
  }

  return [...hrefs];
});

const CHECK_ICON =
  '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';

const onContentClick = async (event: MouseEvent) => {
  const button = (event.target as HTMLElement).closest<HTMLElement>('.code-copy-button');
  if (!button) return;

  const code = button.closest('.code-block-wrapper')?.querySelector('code');
  if (!code?.textContent) return;

  try {
    await navigator.clipboard.writeText(code.textContent);
  } catch {
    return;
  }

  // Imperative, not Vue-reactive: this button lives inside v-html content,
  // outside Vue's render tree -- same constraint as the delegation above.
  const originalHtml = button.innerHTML;
  button.innerHTML = CHECK_ICON;
  setTimeout(() => {
    button.innerHTML = originalHtml;
  }, 1500);
};
</script>
