/**
 * ListingRequests.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, December 14, 2023 at 04:08 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ListingRequests.vue"
import bootstrap from "../bootstrap/ListingRequests"

const app = createApp("listingrequests", AppComponent)
bootstrap(app)
app.mount()
