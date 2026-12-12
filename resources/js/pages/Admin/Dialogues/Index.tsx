import { Head, router } from '@inertiajs/react';
import { useRef, useState } from 'react';
import type { ReactNode } from 'react';
import AdminLayout from '@/layouts/AdminLayout';
import routes from '@/routes/admin/dialogues';
import { useTranslation } from '@/utils/i18n';

type Summary = {
  id: number;
  slug: string;
  title: string;
  hsk_level: number;
  thumbnail: string | null;
  positions: Record<number, number>;
};
type Lesson = {
  id: number;
  published: boolean;
  cover: string | null;
  thumbnail: string | null;
  full: string | null;
  lines: {
    id: number;
    position: number;
    speaker: string | null;
    text: string;
    translation_vi: string;
    audio: string | null;
  }[];
};
type Target = {
  lesson: Summary;
  kind: 'cover' | 'thumbnail' | 'full' | 'line';
  position?: number;
};
type Item = {
  file: File;
  target?: Target;
  error?: string;
  status?: 'pending' | 'saved' | 'failed';
};

function matchFile(file: File, lessons: Summary[], current: Summary): Item {
  const path = file.webkitRelativePath.split('/').slice(0, -1);

  if (path.at(-1) === 'lines') {
    path.pop();
  }

  const lesson = path.length ? lessons.find((l) => l.slug === path.at(-1)) : current;

  if (!lesson) {
    return { file, error: 'unknown' };
  }

  const name = file.name.toLowerCase();

  if (name === 'cover.webp' || name === 'thumbnail.webp') {
    return {
      file,
      target: {
        lesson,
        kind: name === 'cover.webp' ? 'cover' : 'thumbnail',
      },
    };
  }

  if (/^full(-.+)?\.mp3$/.test(name)) {
    return { file, target: { lesson, kind: 'full' } };
  }

  const match = name.match(/^(\d+)(-.+)?\.mp3$/);

  if (!match) {
    return { file, error: 'invalid' };
  }

  const position = Number(match[1]);

  return lesson.positions[position]
    ? { file, target: { lesson, kind: 'line', position } }
    : { file, error: 'unknown' };
}

async function upload(file: File, target: Target) {
  const data = new FormData();
  data.append('file', file);
  data.append('kind', target.kind);

  if (target.position !== undefined) {
    data.append('line_id', String(target.lesson.positions[target.position]));
  }

  const result = await fetch(routes.store.url(target.lesson.id), {
    method: 'POST',
    body: data,
    headers: {
      Accept: 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN':
        document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '',
    },
  });

  return result.status === 204;
}

const panel =
  'rounded-lg border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900';
const button =
  'inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md border border-zinc-200 px-3 py-1.5 text-sm font-semibold hover:border-brand disabled:cursor-default disabled:opacity-50 sm:min-h-9 dark:border-zinc-700';
const primary =
  'min-h-10 rounded-md bg-brand px-4 py-1.5 text-sm font-semibold text-white hover:bg-brand-hover disabled:opacity-50 cursor-pointer sm:min-h-9';
const muted = 'text-sm text-zinc-500 dark:text-zinc-400';

function Index({ lessons, lesson }: { lessons: Summary[]; lesson: Lesson | null }) {
  const { t } = useTranslation();
  const tr = (key: string) => t('dialogues.' + key);
  const [search, setSearch] = useState('');
  const [missing, setMissing] = useState(false);
  const [queue, setQueue] = useState<Item[]>([]);
  const [busy, setBusy] = useState(false);
  const [drag, setDrag] = useState(false);
  const picker = useRef<HTMLInputElement>(null);
  const folder = useRef<HTMLInputElement>(null);
  const target = useRef<Target | undefined>(undefined);
  const review = useRef<HTMLDivElement>(null);
  const current = lessons.find((l) => l.id === lesson?.id);
  const ready = queue.filter((item) => item.target && !item.error && item.status !== 'saved');
  const saved = queue.filter((item) => item.status === 'saved').length;

  function enqueue(files: FileList, selected?: Target) {
    if (!current || busy || !files.length) {
      return;
    }

    const next = queue.filter((item) => item.status !== 'saved');

    for (const file of Array.from(files)) {
      const item: Item = selected ? { file, target: selected } : matchFile(file, lessons, current);
      const dest = item.target;

      if (dest) {
        const image = dest.kind === 'cover' || dest.kind === 'thumbnail';

        if (
          !file.size ||
          file.size > (image ? 4 : 12) * 1024 * 1024 ||
          !file.name.toLowerCase().endsWith(image ? '.webp' : '.mp3')
        ) {
          item.error = 'invalid';
        } else if (
          next.some(
            (x) =>
              !x.error &&
              x.target?.lesson.id === dest.lesson.id &&
              x.target.kind === dest.kind &&
              x.target.position === dest.position,
          )
        ) {
          item.error = 'duplicate';
        }
      }

      next.push(item);
    }

    setQueue(next);
    requestAnimationFrame(() => review.current?.scrollIntoView({ block: 'nearest' }));
  }

  function choose(dest?: Target) {
    const input = picker.current;

    if (!input) {
      return;
    }

    target.current = dest;
    input.multiple = !dest;
    input.accept = !dest
      ? '.webp,.mp3'
      : dest.kind === 'cover' || dest.kind === 'thumbnail'
        ? '.webp'
        : '.mp3';
    input.click();
  }

  async function submit() {
    setBusy(true);
    const update = (item: Item, status: Item['status']) =>
      setQueue((prev) =>
        prev.map((x) =>
          x === item || (x.file === item.file && x.status === 'pending') ? { ...x, status } : x,
        ),
      );

    for (const item of ready) {
      if (!item.target) {
        continue;
      }

      update(item, 'pending');

      try {
        update(item, (await upload(item.file, item.target)) ? 'saved' : 'failed');
      } catch {
        update(item, 'failed');
      }
    }

    setBusy(false);
    router.reload({ only: ['lesson', 'lessons'] });
  }

  function media(kind: Target['kind'], url: string | null, position?: number) {
    if (!current) {
      return null;
    }

    const image = kind === 'cover' || kind === 'thumbnail';

    return (
      <div className="flex min-w-0 flex-wrap items-center gap-3">
        {image ? (
          <div className="flex h-24 w-36 items-center justify-center overflow-hidden rounded-lg bg-zinc-100 dark:bg-zinc-800">
            {url ? (
              <img className="h-full w-full object-cover" src={url} alt={tr(kind)} />
            ) : (
              <span className={muted}>{tr('missing')}</span>
            )}
          </div>
        ) : url ? (
          <audio
            className="h-10 w-64 max-w-full"
            controls
            preload="none"
            src={url}
            aria-label={tr(kind) + ' ' + (position ?? '')}
          />
        ) : (
          <span className="text-sm text-amber-700 dark:text-amber-400">{tr('missing')}</span>
        )}
        <button
          disabled={busy}
          className={url ? button : primary}
          onClick={() => choose({ lesson: current, kind, position })}
        >
          {tr(url ? 'change' : 'choose')}
        </button>
      </div>
    );
  }

  const filtered = lessons.filter((l) =>
    (l.title + ' ' + l.slug + ' HSK ' + l.hsk_level)
      .toLowerCase()
      .includes(search.trim().toLowerCase()),
  );
  const lines = lesson?.lines.filter((l) => !missing || !l.audio) ?? [];

  return (
    <div className="space-y-5 text-zinc-900 dark:text-zinc-100">
      <Head title={tr('library')} />
      <div className="flex items-center gap-3">
        <h1 className="text-2xl font-bold tracking-tight">{tr('library')}</h1>
        <span className="rounded-md bg-brand/10 px-2 py-1 text-sm font-semibold text-brand">
          {lessons.length}
        </span>
      </div>
      <div className="grid items-start gap-5 lg:grid-cols-[minmax(220px,26%)_minmax(0,1fr)]">
        <aside className={panel + ' min-w-0 p-3 lg:sticky lg:top-20'}>
          <input
            type="search"
            aria-label={tr('search')}
            placeholder={tr('search')}
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            className="mb-3 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-[9px] sm:py-[7px] text-sm focus:outline-brand dark:border-zinc-700"
          />
          <div className="max-h-52 space-y-1 overflow-y-auto lg:max-h-[calc(100vh-190px)]">
            {!filtered.length && <p className={muted}>{tr('empty')}</p>}
            {filtered.map((l) => (
              <button
                type="button"
                disabled={busy}
                key={l.id}
                aria-current={l.id === current?.id ? 'page' : undefined}
                onClick={() => {
                  if (l.id !== current?.id && (!ready.length || window.confirm(tr('leave')))) {
                    router.visit(routes.index.url(l.id));
                  }
                }}
                className={
                  'flex w-full cursor-pointer items-center gap-3 rounded-md p-2 text-left ' +
                  (l.id === current?.id
                    ? 'bg-brand/10 text-brand'
                    : 'hover:bg-zinc-100 dark:hover:bg-zinc-800')
                }
              >
                {l.thumbnail ? (
                  <img
                    alt=""
                    className="h-12 w-14 shrink-0 rounded-md object-cover"
                    src={l.thumbnail}
                  />
                ) : (
                  <span className="grid h-12 w-14 shrink-0 place-items-center rounded-md bg-zinc-100 text-lg dark:bg-zinc-800">
                    汉
                  </span>
                )}
                <span className="text-sm font-semibold">
                  {l.title}
                  <span className={'block font-normal ' + muted}>HSK {l.hsk_level}</span>
                </span>
              </button>
            ))}
          </div>
        </aside>
        {current && lesson && (
          <div className="min-w-0 space-y-5">
            <div className="flex flex-wrap items-center gap-3">
              <h2 className="text-xl font-bold">{current.title}</h2>
              {!lesson.published && <span className={muted}>{tr('draft')}</span>}
            </div>
            <input
              hidden
              ref={picker}
              type="file"
              onChange={(e) => {
                if (e.target.files) {
                  enqueue(e.target.files, target.current);
                }

                e.target.value = '';
              }}
            />
            <input
              hidden
              ref={folder}
              type="file"
              multiple
              {...{ webkitdirectory: '' }}
              onChange={(e) => {
                if (e.target.files) {
                  enqueue(e.target.files);
                }

                e.target.value = '';
              }}
            />
            <div
              className={
                'rounded-lg border border-dashed border-brand/70 p-5 text-center ' +
                (drag ? 'bg-brand/20' : 'bg-brand/5')
              }
              onDragOver={(e) => {
                e.preventDefault();
                setDrag(true);
              }}
              onDragLeave={() => setDrag(false)}
              onDrop={(e) => {
                e.preventDefault();
                setDrag(false);
                enqueue(e.dataTransfer.files);
              }}
            >
              <div className="flex flex-wrap items-center justify-center gap-3">
                <strong>{tr('drop')}</strong>
                <button disabled={busy} className={primary} onClick={() => choose()}>
                  ↑ {tr('choose')}
                </button>
                <button disabled={busy} className={button} onClick={() => folder.current?.click()}>
                  {tr('folder')}
                </button>
              </div>
              <p className={'mt-3 ' + muted}>{tr('hint')}</p>
              <p className="mt-1 break-words font-mono text-xs">
                cover.webp · thumbnail.webp (≤ 4 MB) · full.mp3 · 001-….mp3 (≤ 12 MB)
              </p>
            </div>
            {queue.length > 0 && (
              <div ref={review} className={panel + ' p-4'}>
                <h3 className="font-semibold">{tr('review')}</h3>
                <div className="my-3 max-h-64 divide-y divide-zinc-200 overflow-auto text-sm dark:divide-zinc-800">
                  {queue.map((x, i) => (
                    <div key={i} className="flex flex-wrap items-center gap-2 py-2">
                      <span
                        className="min-w-0 flex-1 truncate"
                        title={x.file.webkitRelativePath || x.file.name}
                      >
                        {x.file.name}
                      </span>
                      {x.target && (
                        <span>
                          {x.target.lesson.title} · {tr(x.target.kind)} {x.target.position}
                        </span>
                      )}
                      <span
                        className={
                          x.error || x.status === 'failed'
                            ? 'text-amber-700 dark:text-amber-400'
                            : 'text-brand'
                        }
                      >
                        {x.error ? tr('skip') + ' · ' + tr(x.error) : x.status ? tr(x.status) : ''}
                      </span>
                      {!busy && (
                        <button
                          className="size-8 rounded text-lg"
                          aria-label={tr('remove') + ' ' + x.file.name}
                          onClick={() => setQueue(queue.filter((y) => x !== y))}
                        >
                          ×
                        </button>
                      )}
                    </div>
                  ))}
                </div>
                <div className="flex flex-wrap items-center gap-3">
                  <button disabled={busy || !ready.length} className={primary} onClick={submit}>
                    {tr(busy ? 'pending' : 'save')} ({ready.length})
                  </button>
                  <button className={button} disabled={busy} onClick={() => setQueue([])}>
                    {tr('clear')}
                  </button>
                  <span role="status" className={muted}>
                    {tr('saved')} {saved} / {queue.filter((x) => !x.error).length}
                  </span>
                </div>
              </div>
            )}
            <div className="grid gap-4 xl:grid-cols-2">
              <section className={panel + ' space-y-3 p-4'}>
                <h3 className="font-semibold">{tr('cover')}</h3>
                {lesson.cover ? (
                  <img
                    className="max-h-72 w-full rounded-lg bg-zinc-100 object-contain dark:bg-zinc-800"
                    src={lesson.cover}
                    alt={tr('cover')}
                  />
                ) : (
                  <p className={muted}>{tr('missing')}</p>
                )}
                <button
                  className={button}
                  disabled={busy}
                  onClick={() =>
                    choose({
                      lesson: current,
                      kind: 'cover',
                    })
                  }
                >
                  {tr(lesson.cover ? 'change' : 'choose')}
                </button>
              </section>
              <div className="grid min-w-0 gap-4">
                {(['full', 'thumbnail'] as const).map((k) => (
                  <section className={panel + ' min-w-0 space-y-3 p-4'} key={k}>
                    <h3 className="font-semibold">{tr(k)}</h3>
                    {media(k, lesson[k])}
                  </section>
                ))}
              </div>
            </div>
            <section className={panel + ' divide-y divide-zinc-200 dark:divide-zinc-800'}>
              <div className="flex flex-wrap items-center gap-3 p-4">
                <h3 className="font-semibold">{tr('lines')}</h3>
                <span className="rounded-md bg-brand/10 px-2 text-sm font-semibold text-brand">
                  {lesson.lines.filter((x) => x.audio).length} / {lesson.lines.length}
                </span>
                <label className={'ml-auto ' + muted}>
                  <input
                    className="mr-2 accent-brand"
                    type="checkbox"
                    checked={missing}
                    onChange={(e) => setMissing(e.target.checked)}
                  />
                  {tr('filter')}
                </label>
              </div>
              {!lines.length && (
                <p className={'p-4 ' + muted}>{tr(lesson.lines.length ? 'complete' : 'noLines')}</p>
              )}
              {lines.map((line) => (
                <div
                  key={line.id}
                  className="flex flex-wrap items-center justify-between gap-3 p-4"
                >
                  <div className="flex items-start gap-3">
                    <span className={muted}>{String(line.position).padStart(2, '0')}</span>
                    <div>
                      <p className="text-lg font-medium">
                        <span className="mr-2 text-sm text-brand">{line.speaker}</span>
                        {line.text}
                      </p>
                      <p className={muted}>{line.translation_vi}</p>
                    </div>
                  </div>
                  {media('line', line.audio, line.position)}
                </div>
              ))}
            </section>
          </div>
        )}
      </div>
    </div>
  );
}
Index.layout = (page: ReactNode) => <AdminLayout>{page}</AdminLayout>;
export default Index;
