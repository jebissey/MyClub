# Regenerates the JavaScript files of WebSite from the TypeScript sources of dev/ts.
#   make          rebuild the files whose source changed, then look for orphans
#   make -B       rebuild everything
#   make typecheck  check the types of the folders listed in tsconfig.check.json
#   make adopt    create the missing TypeScript sources from new JavaScript files

TS_DIR  := ts
WEB_DIR := ../WebSite

SOURCES := $(shell find $(TS_DIR) -name '*.ts' ! -name '*.d.ts')
TARGETS := $(SOURCES:$(TS_DIR)/%.ts=$(WEB_DIR)/%.js)

# JavaScript files that have no TypeScript source
ORPHANS := $(filter-out $(TARGETS),$(shell find $(WEB_DIR) -name '*.js' -not -path '$(WEB_DIR)/vendor/*' -not -path '*/tinymce/*'))

.PHONY: all typecheck check-orphans adopt
.DELETE_ON_ERROR:

# Written by npm, so dependencies are reinstalled when package.json changes
DEPS := node_modules/.package-lock.json

all: typecheck $(TARGETS) check-orphans

$(WEB_DIR)/%.js: $(TS_DIR)/%.ts tools/transpile.mjs | $(DEPS)
	@mkdir -p $(@D)
	@echo "tsc $<"
	@node tools/transpile.mjs $< $@

$(DEPS): package.json package-lock.json
	npm install --no-audit --no-fund
	@touch $@

typecheck: $(DEPS)
	npx tsc -p tsconfig.check.json
	npx tsc -p tsconfig.sw.json

check-orphans:
	@test -z "$(ORPHANS)" || { echo "JavaScript without TypeScript source:"; printf '  %s\n' $(ORPHANS); exit 1; }

adopt:
	@for js in $(ORPHANS); do \
		ts=$(TS_DIR)/$${js#$(WEB_DIR)/}; ts=$${ts%.js}.ts; \
		mkdir -p $$(dirname $$ts); cp $$js $$ts; echo "created $$ts"; \
	done
