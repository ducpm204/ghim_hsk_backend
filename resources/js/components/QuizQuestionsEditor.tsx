import InputField from '@/components/Form/InputField';
import type { QuizQuestionForm } from '@/types/quiz';
import { useTranslation } from '@/utils/i18n';

interface Props {
  questions: QuizQuestionForm[];
  onChange: (questions: QuizQuestionForm[]) => void;
  errors: Record<string, string>;
}

export default function QuizQuestionsEditor({
  questions,
  onChange,
  errors,
}: Props) {
  const { t } = useTranslation();
  const update = (index: number, change: Partial<QuizQuestionForm>) =>
    onChange(
      questions.map((question, position) =>
        position === index ? { ...question, ...change } : question,
      ),
    );

  return (
    <section className="space-y-4">
      <h2 className="text-lg font-semibold">{t('quizzes.questions')}</h2>
      {errors.questions && (
        <p role="alert" className="text-sm text-red-600">
          {errors.questions}
        </p>
      )}
      {questions.map((question, index) => (
        <fieldset
          key={question.id ?? `new-${index}`}
          className="space-y-4 rounded-lg border border-zinc-200 p-4 dark:border-zinc-800"
        >
          <legend className="px-2 font-semibold">
            {t('quizzes.questionNumber', { number: index + 1 })}
          </legend>
          <InputField
            name={`questions.${index}.content`}
            label={t('quizzes.content')}
            aria-label={t('quizzes.questionNumber', {
              number: index + 1,
            })}
            required
            maxLength={2000}
            value={question.content}
            onChange={(event) => update(index, { content: event.target.value })}
            error={errors[`questions.${index}.content`]}
          />
          <InputField
            name={`questions.${index}.score`}
            type="number"
            min={1}
            max={32767}
            required
            label={t('quizzes.score')}
            aria-label={t('quizzes.score')}
            value={question.score}
            onChange={(event) =>
              update(index, { score: Number(event.target.value) })
            }
            error={errors[`questions.${index}.score`]}
          />
          <label className="flex items-center gap-2 text-sm">
            <input
              type="checkbox"
              checked={question.active}
              onChange={(event) =>
                update(index, { active: event.target.checked })
              }
            />
            {t('common.active')}
          </label>
          <p className="text-sm text-zinc-500 dark:text-zinc-400">
            {t('quizzes.answerHint')}
          </p>
          {question.answers.map((answer, answerIndex) => (
            <div
              key={answer.id ?? `new-${answerIndex}`}
              className="flex items-start gap-3"
            >
              <label className="flex shrink-0 items-center gap-1 pt-3 text-sm">
                <input
                  type="radio"
                  name={`correct-${index}`}
                  checked={answer.correct}
                  onChange={() =>
                    update(index, {
                      answers: question.answers.map((choice, position) => ({
                        ...choice,
                        correct: position === answerIndex,
                      })),
                    })
                  }
                />
                {t('quizzes.correct')}
              </label>
              <div className="min-w-0 flex-1">
                <InputField
                  layout="vertical"
                  label={t('quizzes.answerNumber', {
                    number: answerIndex + 1,
                  })}
                  aria-label={t('quizzes.answerNumber', {
                    number: answerIndex + 1,
                  })}
                  required
                  maxLength={500}
                  name={`questions.${index}.answers.${answerIndex}.content`}
                  value={answer.content}
                  onChange={(event) =>
                    update(index, {
                      answers: question.answers.map((choice, position) =>
                        position === answerIndex
                          ? {
                              ...choice,
                              content: event.target.value,
                            }
                          : choice,
                      ),
                    })
                  }
                  error={
                    errors[`questions.${index}.answers.${answerIndex}.content`]
                  }
                />
              </div>
              <button
                type="button"
                disabled={question.answers.length <= 2}
                onClick={() =>
                  update(index, {
                    answers: question.answers.filter(
                      (_, position) => position !== answerIndex,
                    ),
                  })
                }
                className="rounded pt-3 text-sm text-red-600 disabled:opacity-40 dark:text-red-400"
              >
                {t('common.delete')}
              </button>
            </div>
          ))}
          {errors[`questions.${index}.answers`] && (
            <p role="alert" className="text-sm text-red-600">
              {errors[`questions.${index}.answers`]}
            </p>
          )}
          <div className="flex gap-4 text-sm">
            <button
              type="button"
              disabled={question.answers.length >= 4}
              onClick={() =>
                update(index, {
                  answers: [
                    ...question.answers,
                    { content: '', correct: false },
                  ],
                })
              }
              className="rounded text-brand disabled:opacity-40"
            >
              {t('quizzes.addAnswer')}
            </button>
            <button
              type="button"
              onClick={() =>
                onChange(questions.filter((_, position) => position !== index))
              }
              className="rounded text-red-600 dark:text-red-400"
            >
              {t('quizzes.removeQuestion')}
            </button>
          </div>
        </fieldset>
      ))}
      <button
        type="button"
        disabled={questions.length >= 100}
        onClick={() =>
          onChange([
            ...questions,
            {
              content: '',
              active: true,
              score: 1,
              answers: [
                { content: '', correct: true },
                { content: '', correct: false },
              ],
            },
          ])
        }
        className="rounded-md border border-brand px-4 py-[9px] sm:py-[7px] text-sm font-semibold text-brand disabled:opacity-40"
      >
        {t('quizzes.addQuestion')}
      </button>
    </section>
  );
}
