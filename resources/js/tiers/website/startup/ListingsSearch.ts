/**
 * ListingsSearch.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, August 25, 2023 at 10:01 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ListingsSearch.vue"
import bootstrap from "../bootstrap/ListingsSearch"

const app = createApp("listingssearch", AppComponent)
bootstrap(app)
app.mount()
