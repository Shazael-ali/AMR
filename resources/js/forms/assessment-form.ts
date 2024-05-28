import { Field } from "@/modules/form/lib/field";
import { Model } from "@/modules/form/lib/model";
import { EmailRule } from "@/modules/form/rules/email";
import { RequiredRule } from "@/modules/form/rules/required";

export class AssessmentForm extends Model {
  get first_name(): Field {
    return this.field(
      "first_name",
      "First Name",
      this.initData?.firstName ?? ""
    );
  }

  get last_name(): Field {
    return this.field("last_name", "Last Name", this.initData?.lastName ?? "");
  }

  get email(): Field {
    return this.field("email", "Email Address", this.initData?.email ?? "");
  }

  get phone(): Field {
    return this.field(
      "phone",
      "Phone Number",
      this.initData?.phoneNumber ?? ""
    );
  }

  get type(): Field {
    return this.field(
      "type",
      "Listing Type",
      this.initData?.listingType ?? {
        value: "sale",
        label: "Sale",
      }
    );
  }

  get property_address(): Field {
    return this.field(
      "property_address",
      "Property Address",
      this.initData?.propertyAddress ?? ""
    );
  }

  get rules(): any[] {
    return [
      [
        [
          this.first_name,
          this.last_name,
          this.email,
          this.type,
          this.property_address,
        ],
        RequiredRule,
      ],
      [[this.email], EmailRule],
    ];
  }
}
