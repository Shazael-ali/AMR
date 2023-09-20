import { Rule } from "../lib/rule";

export class PasswordRule extends Rule {
  get defaultMessage(): string {
    return "{attribute} should contain at least a digit , a special character and 5 letters";
  }
  validate(): Promise<boolean> {
    return new Promise((resolve) => {
      resolve(
        !this.field.value ||
          this.regExp.test(String(this.field.value))
      );
    });
  }

  get regExp(): RegExp {
    return /^(?=(.*\d))(?=(.*[!@#$%^&*]))(?=(.*[a-zA-Z]){5,}).*$/;
  }
}
