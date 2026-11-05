import { t } from './i18n';

export const messError = {
  get en() {
    return {
      fields: {
        name: {
          get required() {
            return t('validation.user.name.required');
          },
          get max() {
            return t('validation.user.name.max');
          },
        },
        email: {
          get required() {
            return t('validation.user.email.required');
          },
          get max() {
            return t('validation.user.email.max');
          },
          get unique_custom() {
            return t('validation.user.email.unique_custom');
          },
          get email() {
            return t('validation.user.email.email');
          },
        },
        password: {
          get required() {
            return t('validation.user.password.required');
          },
          get max() {
            return t('validation.user.password.max');
          },
          get min() {
            return t('validation.user.password.min');
          },
          get password_rule() {
            return t('validation.user.password.password_rule');
          },
          get confirmed() {
            return t('validation.user.password_confirmation.confirmed');
          },
        },
        password_confirmation: {
          get required() {
            return t('validation.user.password_confirmation.required');
          },
        },
        old_password: {
          get required() {
            return t('validation.user.old_password.required');
          },
        },
      },
    };
  },
};

export function validate(
  data: Record<string, any>,
  rules: Record<string, string>,
): Record<string, string> {
  const errors: Record<string, string> = {};

  for (const [field, ruleString] of Object.entries(rules)) {
    const value = data[field];
    const rulesList = ruleString.split('|');

    for (const rule of rulesList) {
      if (!rule) {
        continue;
      }

      let ruleName = rule;
      let ruleArg = '';

      if (rule.includes(':')) {
        const parts = rule.split(':');
        ruleName = parts[0];
        ruleArg = parts[1];
      }

      let hasError = false;

      if (ruleName === 'required') {
        hasError =
          value === undefined ||
          value === null ||
          (typeof value === 'string' && value.trim() === '');
      } else if (ruleName === 'max') {
        const limit = parseInt(ruleArg, 10);
        hasError = typeof value === 'string' && Array.from(value).length > limit;
      } else if (ruleName === 'min') {
        const limit = parseInt(ruleArg, 10);
        hasError = typeof value === 'string' && Array.from(value).length < limit;
      } else if (ruleName === 'email') {
        if (value && typeof value === 'string' && value.trim() !== '') {
          const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          hasError = !emailRegex.test(value);
        }
      } else if (ruleName === 'password_rule') {
        if (value && typeof value === 'string' && value.trim() !== '') {
          const isCorrectLength = value.length >= 8 && value.length <= 16;
          const isAscii = /^[\x20-\x7E]*$/.test(value);
          hasError = !isCorrectLength || !isAscii;
        }
      } else if (ruleName === 'confirmed') {
        const confirmationField = `${field}_confirmation`;
        hasError = value !== data[confirmationField];
      }

      if (hasError) {
        if (ruleName === 'min' || ruleName === 'max') {
          errors[field] = t(`validation.${ruleName}`, { limit: ruleArg });
          break;
        }

        const messageField = field === 'user_name' ? 'name' : field;
        const fieldMsgs =
          messError.en.fields[messageField as keyof typeof messError.en.fields];

        if (fieldMsgs) {
          const msg = fieldMsgs[ruleName as keyof typeof fieldMsgs];

          if (msg) {
            errors[field] = msg;
            break; // Stop evaluating further rules for this field
          }
        }

        errors[field] = t('validation.required');
        break;
      }
    }
  }

  return errors;
}

export function focusAndScrollToFirstError(
  formElement: HTMLFormElement,
  errors: Record<string, string>,
) {
  if (!errors || Object.keys(errors).length === 0) {
    return;
  }

  // Get all controls inside the form in document order
  const elements = Array.from(formElement.elements) as HTMLElement[];

  for (const element of elements) {
    const nameOrId = element.getAttribute('name') || element.getAttribute('id');

    if (nameOrId && errors[nameOrId]) {
      element.focus();
      element.scrollIntoView({ behavior: 'smooth', block: 'center' });
      break;
    }
  }
}
