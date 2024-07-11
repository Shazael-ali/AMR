import { Field } from "@/modules/form/lib/field";
import { Model } from "@/modules/form/lib/model";
import { EmailRule } from "@/modules/form/rules/email";
import { RequiredRule } from "@/modules/form/rules/required";

export class Subscribe extends Model {
  get email(): Field {
    return this.field(
      "email",
      "Your email address",
      this.initData?.email ?? ""
    );
  }

  get rules(): any[] {
    return [
      [[this.email], RequiredRule],
      [[this.email], EmailRule],
    ];
  }
}
