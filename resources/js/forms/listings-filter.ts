import { Field } from "@/modules/form/lib/field"
import { Model } from "@/modules/form/lib/model"

export class ListingsFilter extends Model {

    get listingCountry(): Field {
        return this.field("listingCountry", "Listing Country", this.initData?.listingCountry ?? '')
    }

    get listingType(): Field {
        return this.field("listingType", "Listing Type", this.initData?.listingType ?? '')
    }

    get propertyType(): Field {
        return this.field("propertyType", 'Property Type', this.initData?.propertyType ?? '')
    }

    get beds(): Field {
        return this.field("beds", 'Beds', this.initData?.phoneNumber ?? '')
    }

    get baths(): Field {
        return this.field("baths", 'Baths', this.initData?.baths ?? '')
    }

    get price(): Field {
        return this.field("price", 'Price', this.initData?.price ?? '')
    }

    get area(): Field {
        return this.field("area", 'Area', this.initData?.area ?? '')
    }

    get location(): Field {
        return this.field("location", 'Location', this.initData?.location ?? '')
    }

    get rules(): any[] {
        return []
    }
}
