import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"
import { RequiredRule } from "@/modules/form/rules/required"

export class AssessmentForm extends Model {

    get firstName(): Field {
        return this.field("firstName", "First Name", this.initData?.firstName ?? '')
    }

    get lastName(): Field {
        return this.field("lastName", "Last Name", this.initData?.lastName ?? '')
    }


    get email(): Field {
        return this.field("email", 'Email Address', this.initData?.email ?? '')
    }

    get phoneNumber(): Field {
        return this.field("phoneNumber", 'Phone Number', this.initData?.phoneNumber ?? '')
    }

    get listingType(): Field {
        return this.field("listingType", 'Listing Type', this.initData?.listingType ?? '')
    }

    get propertyAddress(): Field {
        return this.field("propertyAddress", 'Property Address', this.initData?.propertyAddress ?? '')
    }

    get rules(): any[] {
        return [
            [[this.firstName,this.lastName,this.email,this.phoneNumber,this.listingType,this.propertyAddress], RequiredRule],
        ]
    }
}
