# Regenerates the JavaScript files of WebSite from the TypeScript sources of dev/ts.
#   make        rebuild the files whose source changed
#   make -B     rebuild everything

TS_DIR  := ts
WEB_DIR := ../WebSite

SOURCES := $(shell find $(TS_DIR) -name '*.ts' ! -name '*.d.ts')
TARGETS := $(SOURCES:$(TS_DIR)/%.ts=$(WEB_DIR)/%.js)

.PHONY: all
.DELETE_ON_ERROR:

all: $(TARGETS)

$(WEB_DIR)/%.js: $(TS_DIR)/%.ts tools/transpile.mjs | node_modules/typescript
	@mkdir -p $(@D)
	@echo "tsc $<"
	@node tools/transpile.mjs $< $@

node_modules/typescript:
	npm install --no-audit --no-fund
