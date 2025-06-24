/**
 * OffPlanFilters.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, June 24, 2025 at 12:44 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/OffPlanFilters.vue"
import bootstrap from "../bootstrap/OffPlanFilters"

const app = createApp("offplanfilters", AppComponent)
bootstrap(app)
app.mount()
