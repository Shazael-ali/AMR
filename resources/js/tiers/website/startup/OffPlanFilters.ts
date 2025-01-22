/**
 * OffPlanFilters.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, January 17, 2025 at 10:12 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/OffPlanFilters.vue"
import bootstrap from "../bootstrap/OffPlanFilters"

const app = createApp("offplanfilters", AppComponent)
bootstrap(app)
app.mount()
