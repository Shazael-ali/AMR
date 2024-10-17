/**
 * ListingRequests.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, July 4, 2024 at 10:45 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ListingRequests.vue"
import bootstrap from "../bootstrap/ListingRequests"

const app = createApp("listingrequests", AppComponent)
bootstrap(app)
app.mount()
