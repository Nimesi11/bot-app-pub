import {useEffect, useState} from "react";


import {Filter} from './Filter.jsx';
import {MailingTable} from './MailingTable.jsx';
import styled from "styled-components";
import {Button, FormGroup} from "react-bootstrap";

const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})`
`

export function MailingCreatePage({data, csrfToken}) {
    const [bots, setBots] = useState(data.bots);
    const [steps, setSteps] = useState(data.steps)
    const [tags, setTags] = useState(data.tags)
    const [stepsBots, setStepsBot] = useState([])

    const [searchTerm, setSearchTerm] = useState("");
    const [showSuggestions, setShowSuggestions] = useState(false);

    const [name, setName] = useState("");
    const [bot, setBot] = useState(-1)
    const [step, setStep] = useState(-1);
    const [once, setOnce] = useState(false)
    const [dateTime, setDateTime] = useState();
    const [period, setPeriod] = useState(1);
    const [sendByTag, setSendByTag] = useState(false);
    const [sendByDelay, setSendByDelay] = useState(false);
    const [tag, setTag] = useState(-1);
    const [delay, setDelay] = useState(1);

    useEffect(() => {
        setBots(data.bots);

        if (sendByTag) {
            setTag(tags[0].id)
        }
    }, [data.bots, sendByTag]);

    const handleInputChange = (e) => {
        const value = e.target.value;
        setSearchTerm(value);

        if (value.length > 0) {
            const filtered = data.bots.filter((bot) =>
                bot.name.toLowerCase().includes(value.toLowerCase())
            );
            setBots(filtered);
        } else {
            setBots(data.bots);
        }
        setShowSuggestions(true);
    };

    const handleSelectBot = (bot) => {
        setSearchTerm(bot.name);
        setBot(bot);
        setStep(steps[bot.id][0].id)
        setShowSuggestions(false);
        setStepsBot(steps[bot.id])
    };

    const handleBlur = () => {
        setTimeout(() => setShowSuggestions(false), 200); // Даем время на клик
    };

    const create = () => {
        console.log(step)
        fetch('/mailing', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({//
                '_token': csrfToken,
                'name': name,
                'bot': bot.id,
                'step': step,
                'once': once,
                'time': dateTime,
                'datetime': dateTime,
                'period': period,
                'isTag': sendByTag ? 1 : 0,
                'tag': sendByTag ? tag : -1,
                'isDeferred': sendByDelay ? 1 : 0,
                'deferred': sendByDelay ? delay : -1,
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') {
                    window.location.reload();
                }
            })
            .catch(err => {
                console.log(err.message)
            })
    }

    return <>
        <div className="mb-3">
            <label htmlFor="inputName">Название</label>
            <input type="text" className="form-control required" id="inputName" value={name}
                   onChange={(e) => setName(e.target.value)}
            />
        </div>
        <div className="mb-3" style={{position: "relative"}}>
            <label htmlFor="botSearch">Бот</label>
            <input
                type="text"
                className="form-control"
                id="botSearch"
                placeholder="Поиск.."
                value={searchTerm}
                onChange={handleInputChange}
                onFocus={() => setShowSuggestions(true)}
                onBlur={handleBlur} // Закрываем список при потере фокуса
            />
            {showSuggestions && (
                <ul style={{
                    position: "absolute",
                    width: "100%",
                    maxHeight: "200px",
                    overflowY: "auto",
                    background: "white",
                    border: "1px solid #ddd",
                    borderRadius: "4px",
                    listStyle: "none",
                    padding: "0",
                    margin: "0",
                    zIndex: 1000
                }}>
                    {bots.length > 0 ? (
                        bots.map((bot) => (
                            <li
                                key={bot.id}
                                onClick={() => handleSelectBot(bot)}
                                style={{
                                    padding: "10px",
                                    cursor: "pointer",
                                    transition: "background 0.2s"
                                }}
                                onMouseEnter={(e) => e.target.style.background = "#f0f0f0"}
                                onMouseLeave={(e) => e.target.style.background = "white"}
                            >
                                {bot.name}
                            </li>
                        ))
                    ) : (
                        <li>Ничего не найдено</li>
                    )}
                </ul>
            )}
        </div>
        <div className="mb-3">
            <label htmlFor="botTimezone">Блок</label>
            <select className="form-control" id="project" name="project"
                    value={step} onChange={e => setStep(parseInt(e.target.value, 10))} required>
                {stepsBots.length > 0 && (
                    stepsBots.map((step, index) => {
                        return <option key={index} value={parseInt(step.id, 10)}>{step.name}</option>;
                    })
                )}
            </select>
        </div>
        <div className="mb-3">
            <label htmlFor="inputOneTime">
                <input
                    type="checkbox"
                    id="inputOneTime"
                    checked={once}
                    onChange={(e) => setOnce(e.target.checked)}
                />
                Один раз
            </label>
        </div>
        <div className="mb-3">
            <label htmlFor="inputDateTime">
                {once ? "Дата и время" : "Время"}
            </label>
            <input
                type={once ? "datetime-local" : "time"}
                id="inputDateTime"
                className="form-control"
                value={dateTime}
                onChange={(e) => setDateTime(e.target.value)}
                placeholder="dd.mm.yy, --:--"
            />
        </div>
        <div className="mb-3">
            <label htmlFor="inputRegularPeriod">Период рассылки в днях (по умолчанию всегда 1 - каждый день):</label>
            <input type="number" id="inputRegularPeriod" className="form-control" value={period}
                   onChange={(e) => setPeriod(parseInt(e.target.value, 10))}
            />
        </div>
        <div className="mb-3">
            <input
                type="checkbox"
                className="form-check-input"
                checked={sendByTag}        // ваш стейт
                onChange={(e) => setSendByTag(e.target.checked)}
            />
            <label className="form-check-label">Рассылать по тегу</label>
        </div>
        <div className="mb-3">
            {sendByTag && (
                <>
                    <label htmlFor="botTimezone" className="form-check-label">Тег</label>
                    <select className="form-control" id="project" name="project"
                            value={tag} onChange={e => setTag(parseInt(e.target.value, 10))} required>
                        {tags.length > 0 && (
                            tags.map((tag, index) => {
                                return <option key={index} value={parseInt(tag.id, 10)}>{tag.name}</option>;
                            })
                        )}
                    </select>
                </>
            )}
        </div>
        <div className="mb-3">
            <input
                type="checkbox"
                className="form-check-input"
                checked={sendByDelay}      // ваш стейт
                onChange={(e) => setSendByDelay(e.target.checked)}
            />
            <label className="form-check-label">Рассылка по задержке</label>
        </div>
        <div className="mb-3">
            {sendByDelay && (
                <>
                    <label className="form-label">Через сколько дней после получения тега включить рассылку:</label>
                    <input
                        type="number"
                        className="form-control"
                        value={delay}        // ваш стейт
                        onChange={(e) => setDelay(parseInt(e.target.value, 10))}
                    />
                </>
            )}
        </div>
        <div className="mb-3">
            <Button variant="primary" onClick={create}>
                Создать
            </Button>
        </div>
    </>;
}