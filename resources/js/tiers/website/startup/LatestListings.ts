/**
 * LatestListings.vue Startup File
 *
 * @project amr
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, August 29, 2023 at 09:05 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/LatestListings.vue"
import bootstrap from "../bootstrap/LatestListings"

const app = createApp("latestlistings", AppComponent)
bootstrap(app)
app.mount()
